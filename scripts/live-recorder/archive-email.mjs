/**
 * Lossless, streaming ZIP delivery for completed live MP4s.
 * ZIP is stored (not recompressed); the source MP4 is deleted only after email acceptance.
 */
import archiver from 'archiver';
import { PassThrough } from 'node:stream';
import { Upload } from '@aws-sdk/lib-storage';
import { GetObjectCommand, HeadObjectCommand, DeleteObjectCommand } from '@aws-sdk/client-s3';
import { getSignedUrl } from '@aws-sdk/s3-request-presigner';

const MAX_BYTES = 10 * 1024 * 1024 * 1024;
const LINK_SECONDS = 7 * 24 * 60 * 60;

export async function archiveAndEmailRecording({ s3, bucket, account, key }) {
  const base = process.env.LIVE_RECORDER_URL?.trim().replace(/\/+$/, '').replace(/\/api$/i, '');
  const secret = process.env.LIVE_RECORDER_SECRET;
  if (!base || !secret) throw new Error('Archive email delivery is not configured');
  const source = await s3.send(new HeadObjectCommand({ Bucket: bucket, Key: key }));
  const bytes = Number(source.ContentLength || 0);
  if (!bytes || bytes > MAX_BYTES) throw new Error('Recording exceeds the 10 GB delivery limit or is empty');

  const filename = key.split('/').at(-1);
  const zipName = filename.replace(/\.mp4$/i, '.zip');
  const zipKey = 'archives/' + account + '/' + zipName;
  const input = await s3.send(new GetObjectCommand({ Bucket: bucket, Key: key }));
  if (!input.Body) throw new Error('Could not read the completed MP4 from private storage');

  const output = new PassThrough();
  const archive = archiver('zip', { store: true, forceZip64: true });
  const upload = new Upload({
    client: s3,
    params: { Bucket: bucket, Key: zipKey, Body: output, ContentType: 'application/zip', CacheControl: 'private, no-store' },
    queueSize: 2, partSize: 8 * 1024 * 1024, leavePartsOnError: false,
  });
  upload.on('httpUploadProgress', progress => {
    if (progress.loaded) console.log(new Date().toISOString(), account, 'ZIP_UPLOAD_PROGRESS', progress.loaded, 'bytes');
  });
  const uploaded = upload.done();
  archive.on('error', error => output.destroy(error));
  input.Body.on?.('error', error => archive.destroy(error));
  archive.pipe(output);
  archive.append(input.Body, { name: filename });
  try {
    console.log(new Date().toISOString(), account, 'ZIP_STREAM_STARTED', filename, bytes, 'source bytes');
    await archive.finalize();
    await uploaded;
    const zipped = await s3.send(new HeadObjectCommand({ Bucket: bucket, Key: zipKey }));
    console.log(new Date().toISOString(), account, 'ZIP_UPLOAD_VERIFIED', zipName, zipped.ContentLength, 'bytes');
    if (!zipped.ContentLength) throw new Error('ZIP upload could not be verified');
    const url = await getSignedUrl(s3, new GetObjectCommand({
      Bucket: bucket, Key: zipKey,
      ResponseContentDisposition: 'attachment; filename="' + zipName.replace(/["\\\\]/g, '_') + '"',
    }), { expiresIn: LINK_SECONDS });
    const response = await fetch(base + '/api/internal/live-recordings/' + encodeURIComponent(account) + '/archive-email', {
      method: 'POST',
      headers: { Authorization: 'Bearer ' + secret, 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ filename: zipName, download_url: url, bytes, zip_bytes: zipped.ContentLength }),
      signal: AbortSignal.timeout(90000),
    });
    if (!response.ok) throw new Error('SmartDesk could not send the recording email (HTTP ' + response.status + ')');
    const delivery = await response.json().catch(() => ({}));
    if (delivery?.ok !== true || !delivery?.message_id) {
      throw new Error('SmartDesk did not confirm that the recording email was accepted');
    }
    // The private ZIP remains available for the 7-day email link. Remove the
    // MP4 from recordings/ only after Brevo has accepted the email, so it no
    // longer appears in SmartDesk's "Opgeslagen video's" list.
    try {
      await s3.send(new DeleteObjectCommand({ Bucket: bucket, Key: key }));
      console.log(new Date().toISOString(), account, 'SOURCE_MP4_DELETED_AFTER_EMAIL', filename);
    } catch (deleteError) {
      console.error(new Date().toISOString(), account, 'SOURCE_MP4_DELETE_FAILED', filename, deleteError?.name || 'S3Error');
    }
    console.log(new Date().toISOString(), account, 'LOSSLESS_ZIP_EMAILED', zipName, zipped.ContentLength, 'bytes; link expires in 7 days');
    return zipKey;
  } catch (error) {
    output.destroy();
    await upload.abort().catch(() => {});
    throw error;
  }
}
