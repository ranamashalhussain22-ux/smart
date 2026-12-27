/**
 * Shared live recorder worker. Account assignments are loaded from SmartDesk
 * and reconciled continuously; removed accounts finish their current MP4.
 */
import { S3Client, ListMultipartUploadsCommand, AbortMultipartUploadCommand } from '@aws-sdk/client-s3';
import { runHlsMonitor } from './hls-monitor.mjs';
import { setTimeout as delay } from 'node:timers/promises';

const primary = process.env.LIVE_ACCOUNT;
const fallbackSets = {
  knock1knock: ['knock1knock'],
  emyii: ['emyii', 'cutefacebigass', 'cleopatra_sinns', 'bamby_baby', 'wasianbby', 'miaside', 'julesxdann', 'leo_kitty', 'ricasashaa', 'ms_dira', 'kategoodg1rl', 'kyrrax23', 'villanelle_l', 'denobluora'],
};
if (!fallbackSets[primary]) throw new Error('LIVE_ACCOUNT must be knock1knock or emyii');

for (const key of ['LIVE_S3_ENDPOINT', 'LIVE_S3_BUCKET', 'LIVE_S3_REGION', 'LIVE_S3_ACCESS_KEY_ID', 'LIVE_S3_SECRET_ACCESS_KEY']) {
  if (!process.env[key]) throw new Error('Missing required configuration: ' + key);
}
if (!process.env.LIVE_S3_ENDPOINT.startsWith('https://')) throw new Error('Private bucket must use HTTPS');

const s3 = new S3Client({
  endpoint: process.env.LIVE_S3_ENDPOINT,
  region: process.env.LIVE_S3_REGION,
  forcePathStyle: process.env.LIVE_S3_URL_STYLE !== 'virtual-host',
  maxAttempts: 3,
  credentials: {
    accessKeyId: process.env.LIVE_S3_ACCESS_KEY_ID,
    secretAccessKey: process.env.LIVE_S3_SECRET_ACCESS_KEY,
  },
});
const bucket = process.env.LIVE_S3_BUCKET;
const shutdown = new AbortController();
process.once('SIGTERM', () => shutdown.abort());
process.once('SIGINT', () => shutdown.abort());

if (primary === 'knock1knock') {
  const cutoff = Date.now() - 24 * 60 * 60 * 1000;
  let keyMarker, uploadIdMarker, aborted = 0;
  do {
    const page = await s3.send(new ListMultipartUploadsCommand({
      Bucket: bucket, Prefix: 'recordings/', KeyMarker: keyMarker, UploadIdMarker: uploadIdMarker,
    }));
    for (const upload of page.Uploads || []) {
      if (!upload.Key?.startsWith('recordings/') || !upload.UploadId || !upload.Initiated) continue;
      if (upload.Initiated.getTime() >= cutoff) continue;
      await s3.send(new AbortMultipartUploadCommand({ Bucket: bucket, Key: upload.Key, UploadId: upload.UploadId }));
      aborted++;
    }
    keyMarker = page.IsTruncated ? page.NextKeyMarker : undefined;
    uploadIdMarker = page.IsTruncated ? page.NextUploadIdMarker : undefined;
  } while (keyMarker || uploadIdMarker);
  console.log('Stale incomplete multipart uploads cleaned:', aborted);
}

const active = new Map();
const configuredBase = process.env.LIVE_RECORDER_URL?.trim().replace(/\\/+$/, '').replace(/\\/api$/i, '');
const secret = process.env.LIVE_RECORDER_SECRET;

async function fetchAccounts() {
  if (!configuredBase || !secret) return fallbackSets[primary];
  const response = await fetch(configuredBase + '/api/internal/live-recordings/accounts?worker=' + encodeURIComponent(primary), {
    headers: { Authorization: 'Bearer ' + secret, Accept: 'application/json' },
    cache: 'no-store',
    signal: AbortSignal.timeout(10000),
  });
  if (!response.ok) throw new Error('Account registry request failed (HTTP ' + response.status + ')');
  const payload = await response.json();
  if (!Array.isArray(payload.accounts)) throw new Error('Invalid account registry response');
  return [...new Set(payload.accounts.filter(value => typeof value === 'string' && /^[a-z0-9_]{1,30}$/.test(value)))];
}

function startAccount(account) {
  const controller = new AbortController();
  const promise = runHlsMonitor({ s3, bucket, account, signal: controller.signal })
    .catch(error => console.error(account, 'recorder monitor stopped unexpectedly:', error?.message || error))
    .finally(() => {
      if (active.get(account)?.controller === controller) active.delete(account);
    });
  active.set(account, { controller, promise });
  console.log('Dynamic recorder monitor started:', account);
}

async function reconcile(accounts) {
  const wanted = new Set(accounts);
  for (const [account, entry] of active) {
    if (!wanted.has(account)) {
      console.log('Account removed; gracefully finalizing current recording:', account);
      entry.controller.abort();
      await entry.promise;
    }
  }
  for (const account of wanted) {
    if (!active.has(account) && !shutdown.signal.aborted) startAccount(account);
  }
  console.log('Live account registry reconciled:', [...wanted].join(', ') || '(none)');
}

await reconcile(fallbackSets[primary]);
while (!shutdown.signal.aborted) {
  try {
    await reconcile(await fetchAccounts());
  } catch (error) {
    console.error('Dynamic account refresh failed; current monitors remain active:', error?.message || error);
  }
  await Promise.race([delay(30000), new Promise(resolve => shutdown.signal.addEventListener('abort', resolve, { once: true }))]);
}
for (const entry of active.values()) entry.controller.abort();
await Promise.all([...active.values()].map(entry => entry.promise));
