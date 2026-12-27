/**
 * Continuous HLS-only recorder for the owner's publicly playable rooms.
 * Shares the existing Railway recorder's private S3 connection but does not
 * share its browser, Xvfb display or PulseAudio sink.
 * Never log signed HLS URLs, FFmpeg arguments, cookies or credentials.
 */
import { spawn } from 'node:child_process';
import { setTimeout as delay } from 'node:timers/promises';
import { PutObjectCommand, HeadObjectCommand, DeleteObjectCommand } from '@aws-sdk/client-s3';
import { Upload } from '@aws-sdk/lib-storage';
import { findPublicMedia, probePublicRoom, hlsFfmpegArgs } from './public-hls.mjs';
import { nextPollDelay } from './schedule.mjs';
import { archiveAndEmailRecording } from './archive-email.mjs';

const isValidAccount = account => typeof account === 'string' && /^[a-z0-9_]{1,30}$/.test(account);
const POLL_MS = 60_000;

// These messages contain only broad failure categories, never signed HLS URLs,
// user content, cookies, headers or extractor stderr.
export function describePublicStreamIssue(source) {
  const detail = String(source?.detail || '').slice(0, 180);
  if (/HTTP 429/i.test(detail)) return 'tijdelijke limiet op de publieke streamcontrole (HTTP 429)';
  if (/HTTP 403/i.test(detail)) return 'publieke streambron weigert toegang (HTTP 403)';
  if (/HTTP 404/i.test(detail)) return 'publieke streambron niet gevonden (HTTP 404)';
  if (/time-out/i.test(detail)) return 'publieke streambron reageert niet (time-out)';
  if (/Geen afzonderlijke publieke video- en audiobron gevonden/i.test(detail)) {
    return 'geen afzonderlijke publieke video- en audiotracks beschikbaar';
  }
  return 'publieke streambron niet toegankelijk of afspeelbaar';
}

export function isPlayable(source) {
  return source?.kind === 'live' && Array.isArray(source.urls) && source.urls.length >= 2;
}

export function hlsContinuousArgs(urls) {
  const args = hlsFfmpegArgs(urls);
  // This is a full-live recording, not the earlier one-time 30-second test.
  if (args.includes('-t')) throw new Error('Continuous recorder must not have a time limit');
  return args;
}

function safeErrorDetails(error) {
  const message = String(error?.message || error)
    .replace(/https?:\/\/\S+/gi, '[url]')
    .replace(/(token|signature|authorization|secret|key)=([^&\s]+)/gi, '$1=[redacted]')
    .slice(0, 160);
  const code = error?.Code || error?.code || '';
  const status = error?.$metadata?.httpStatusCode || '';
  return [error?.name || 'Error', status, code, message].filter(Boolean).join(' ').slice(0, 220);
}

function classifyFfmpegIssue(value) {
  const message = String(value || '').toLowerCase();
  if (/403|forbidden/.test(message)) return 'HTTP 403';
  if (/429|too many requests/.test(message)) return 'HTTP 429';
  if (/404|not found/.test(message)) return 'HTTP 404';
  if (/timed out|timeout|etimedout/.test(message)) return 'network timeout';
  if (/server returned 5\d\d/.test(message)) return 'HTTP 5xx';
  if (/connection refused|network is unreachable|connection reset/.test(message)) return 'network connection error';
  if (/invalid data|could not find codec|matches no streams/.test(message)) return 'invalid or unsupported media stream';
  return 'FFmpeg input/output error';
}

export async function reportHlsStatus({ s3, bucket, account, state, message, lastSaved = null }) {
  const checked_at = new Date().toISOString();
  // LIVE_RECORDER_URL may be configured as either the app origin or an origin ending in /api.
  // Laravel's api.php routes already receive the /api prefix, so normalize it exactly once.
  const configuredBase = process.env.LIVE_RECORDER_URL?.trim().replace(/\/+$/, '');
  const ingestBase = configuredBase?.replace(/\/api$/i, '');
  const ingestSecret = process.env.LIVE_RECORDER_SECRET;
  if (ingestBase && ingestSecret) {
    try {
      const response = await fetch(`${ingestBase}/api/internal/live-recordings/${encodeURIComponent(account)}/status`, {
        method: 'POST',
        headers: { Authorization: `Bearer ${ingestSecret}`, 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ status: state, message, last_saved: lastSaved }),
        signal: AbortSignal.timeout(10000),
      });
      if (!response.ok) throw new Error(`SmartDesk status ingest failed (HTTP ${response.status})`);
      console.log(checked_at, account, state, message);
      return;
    } catch (error) {
      console.error(account, 'SmartDesk status ingest unavailable; falling back to private S3', safeErrorDetails(error));
    }
  }
  await s3.send(new PutObjectCommand({
    Bucket: bucket, Key: 'status/' + account + '.json',
    Body: JSON.stringify({ account, status: state, message, checked_at, last_saved: lastSaved }),
    ContentType: 'application/json', CacheControl: 'no-store',
  }));
  console.log(checked_at, account, state, message, ingestBase ? '(S3 status fallback)' : '');
}

export async function pollManualStop(account) {
  const configuredBase = process.env.LIVE_RECORDER_URL?.trim().replace(/\/+$/, '');
  const ingestBase = configuredBase?.replace(/\/api$/i, '');
  const secret = process.env.LIVE_RECORDER_SECRET;
  if (!ingestBase || !secret) return false;
  try {
    const response = await fetch(ingestBase + '/api/internal/live-recordings/' + encodeURIComponent(account) + '/control', {
      headers: { Authorization: 'Bearer ' + secret, Accept: 'application/json' },
      cache: 'no-store',
      signal: AbortSignal.timeout(5000),
    });
    if (!response.ok) throw new Error('Stop-command poll failed (HTTP ' + response.status + ')');
    const command = await response.json();
    return command?.action === 'stop_and_save';
  } catch (error) {
    console.error(account, 'manual stop command check unavailable', safeErrorDetails(error));
    return false;
  }
}

async function bounded(promise, ms, onTimeout) {
  let timer;
  try {
    return await Promise.race([
      promise,
      new Promise((_, reject) => {
        timer = setTimeout(() => {
          onTimeout?.();
          reject(new Error('Recorder operation timed out'));
        }, ms);
      }),
    ]);
  } finally {
    clearTimeout(timer);
  }
}

export async function startHlsCapture({ s3, bucket, account, urls }) {
  if (!isValidAccount(account)) throw new Error('Unexpected extra account');
  const filename = new Date().toISOString().replace(/[:.]/g, '-') + '_' + account + '.mp4';
  const key = 'recordings/' + account + '/' + filename;
  // Never print the signed URLs embedded in these process arguments.
  const proc = spawn('ffmpeg', hlsContinuousArgs(urls), { stdio: ['ignore', 'pipe', 'pipe'] });
  let exitInfo = null;
  let ffmpegIssue = 'no FFmpeg diagnostic';
  proc.stderr.on('data', chunk => { ffmpegIssue = classifyFfmpegIssue(chunk); });
  const exited = new Promise((resolve, reject) => {
    proc.once('error', reject);
    proc.once('exit', (code, signal) => {
      exitInfo = { code, signal };
      resolve(exitInfo);
    });
  });
  // Ensure errors are always observed, even if the process fails before stop().
  void exited.catch(() => {});
  const upload = new Upload({
    client: s3,
    params: {
      Bucket: bucket, Key: key, Body: proc.stdout,
      ContentType: 'video/mp4', CacheControl: 'private, no-store',
    },
    queueSize: 2, partSize: 8 * 1024 * 1024, leavePartsOnError: false,
  });
  let uploadFailure = null;
  const uploaded = upload.done().then(
    () => ({ ok: true }),
    error => { uploadFailure = error; return { ok: false }; },
  );
  let finished = false;
  return {
    key,
    async check() {
      const result = await Promise.race([uploaded, delay(15).then(() => null)]);
      if (result && !result.ok) throw new Error('Private S3 upload interrupted: ' + safeErrorDetails(uploadFailure));
      return exitInfo !== null || proc.exitCode !== null;
    },
    async stop() {
      if (finished) return key;
      finished = true;
      if (!exitInfo && proc.exitCode === null) proc.kill('SIGINT');
      try {
        // On a stopped stream, FFmpeg must finalize the MP4 and close stdout.
        const exit = await bounded(exited, 30_000, () => proc.kill('SIGKILL'));
        const result = await bounded(uploaded, 30_000);
        if (!result.ok) throw new Error('Private S3 upload failed: ' + safeErrorDetails(uploadFailure));
        if (exit.code !== 0 && exit.code !== 255 && exit.signal !== 'SIGINT') {
          throw new Error('FFmpeg exited with code ' + exit.code + ' (' + ffmpegIssue + ')');
        }
        const head = await s3.send(new HeadObjectCommand({ Bucket: bucket, Key: key }));
        if (!head.ContentLength || head.ContentLength < 100_000) {
          throw new Error('Recorded MP4 was too small');
        }
        console.log(new Date().toISOString(), account, 'S3_MP4_SAVED', filename, head.ContentLength, 'bytes');
        return key;
      } catch (error) {
        await s3.send(new DeleteObjectCommand({ Bucket: bucket, Key: key })).catch(() => {});
        throw new Error('Recording was not verified in private S3: ' + safeErrorDetails(error));
      }
    },
  };
}

/**
 * Monitor each additional owner-controlled live room every minute.
 * Starts when public video+audio become playable and finishes on stream end,
 * with tolerance for brief missing status checks.
 */
export async function runHlsMonitor({
  s3, bucket, account = 'cutefacebigass', signal,
  discover = findPublicMedia, startCapture = startHlsCapture,
  report = reportHlsStatus, sleep = delay, intervalMs = POLL_MS, requestStop = pollManualStop,
}) {
  if (!isValidAccount(account)) throw new Error('Unexpected extra account');
  if (!signal) throw new Error('Abort signal required');
  let recording = null;
  let confirmedOffline = 0;
  let lastSaved = null;
  let pendingManualStop = false;
  const abort = new Promise(resolve => {
    if (signal.aborted) resolve();
    else signal.addEventListener('abort', resolve, { once: true });
  });
  const publish = async (state, message) => {
    try { await report({ s3, bucket, account, state, message, lastSaved }); }
    catch (error) { console.error(account, 'status update failed; retrying next poll', error?.name || 'S3Error', error?.$metadata?.httpStatusCode || 'no-http-status', error?.Code || error?.code || 'no-error-code'); }
  };

  const finishAndEmail = async (capture, reason) => {
    const key = await capture.stop();
    lastSaved = key.split('/').at(-1);
    console.log(account, reason, lastSaved);
    try {
      const zipKey = await archiveAndEmailRecording({ s3, bucket, account, key });
      console.log(account, 'RECORDING_EMAIL_CONFIRMED', zipKey);
      return { key, emailed: true };
    } catch (emailError) {
      // The MP4 remains in private S3 if ZIP creation or email delivery fails.
      console.error(account, 'RECORDING_EMAIL_FAILED_MP4_RETAINED', safeErrorDetails(emailError));
      return { key, emailed: false };
    }
  };

  await publish('unknown', 'Automatische recorder gestart; controle elke minuut');
  while (!signal.aborted) {
    const pollStarted = Date.now();
    try {
      // Check the public room page first so dashboard status is not held
      // hostage by slow yt-dlp/HLS extraction.
      const room = await bounded(probePublicRoom(account), 10_000);
      if (signal.aborted) break;
      console.log(account, 'public room probe:', room?.kind || 'unknown', room?.detail || 'no detail');
      if (room.kind === 'live') {
        await publish('live', 'Chaturbate bevestigt LIVE; controleren of opnamebron beschikbaar is');
      } else if (room.kind === 'offline') {
        await publish('offline', 'Chaturbate bevestigt dat de kamer offline is');
      } else {
        await publish('unknown', room.detail || 'Chaturbate-status niet bevestigd; automatische hercontrole');
      }
      let source = await bounded(discover(account), 35_000);
      console.log(account, 'public HLS discovery:', source?.kind || 'unknown', source?.detail || 'no detail',
        'tracks:', Array.isArray(source?.urls) ? source.urls.length : 0);
      if (room.kind === 'live' && source?.roomLive !== true) source = { ...source, roomLive: true };
      if (room.kind === 'offline' && source?.kind !== 'live') source = { ...source, kind: 'offline', roomLive: false };
      if (signal.aborted) break;
      const live = isPlayable(source);
      if (recording && pendingManualStop) {
        const done = recording;
        recording = null;
        pendingManualStop = false;
        await publish('uploading', 'Handmatig stoppen gekozen; huidige MP4 wordt opgeslagen');
        const result = await finishAndEmail(done, 'manual segment saved');
        if (!result.emailed) await publish('error', 'MP4 veilig opgeslagen, maar e-mail is niet bevestigd; opname blijft privé bewaard');
        if (live) {
          recording = await startCapture({ s3, bucket, account, urls: source.urls });
          confirmedOffline = 0;
          await publish('recording', 'Fragment opgeslagen; volgende opname loopt automatisch door');
        } else {
          await publish('offline', 'Opname opgeslagen; wachten op volgende live');
        }
      } else if (recording && await recording.check()) {
        const done = recording;
        recording = null;
        await publish('uploading', 'Livestream beëindigd; MP4 wordt gecontroleerd');
        const result = await finishAndEmail(done, 'completed');
        confirmedOffline = 0;
        await publish(result.emailed ? 'offline' : 'error', result.emailed ? 'Opname per e-mail verstuurd; wachten op volgende live' : 'MP4 veilig opgeslagen, maar e-mail is niet bevestigd');
      } else if (!recording && live) {
        recording = await startCapture({ s3, bucket, account, urls: source.urls });
        confirmedOffline = 0;
        await publish('recording', 'Live gedetecteerd: beeld en geluid worden automatisch opgenomen');
      } else if (recording) {
        // A transient extractor outage (unknown/HTTP 403/429/timeout) does
        // not prove the live HLS recorder has stopped. Only confirmed offline
        // polls or FFmpeg finishing may close the recording.
        confirmedOffline = source?.kind === 'offline' ? confirmedOffline + 1 : 0;
        if (confirmedOffline >= 2) {
          const done = recording;
          recording = null;
          await publish('uploading', 'Stream niet meer beschikbaar; MP4 wordt afgerond');
          const result = await finishAndEmail(done, 'completed');
          confirmedOffline = 0;
          await publish(result.emailed ? 'offline' : 'error', result.emailed ? 'Opname per e-mail verstuurd; wachten op volgende live' : 'MP4 veilig opgeslagen, maar e-mail is niet bevestigd');
        } else {
          await publish('recording', live
            ? 'Livestream wordt automatisch opgenomen'
            : source?.kind === 'offline'
              ? 'Opname loopt; offline nog niet bevestigd (volgende controle over een minuut)'
              : 'Opname loopt; tijdelijke statusstoring (' + describePublicStreamIssue(source) + ')');
        }
      } else {
        // A public room status can confirm LIVE even when HLS tracks are hidden.
        // Show that truth in the dashboard, but never start a recording without
        // verified video and audio URLs.
        const offline = source?.kind === 'offline';
        const roomLive = source?.roomLive === true;
        await publish(offline ? 'offline' : roomLive ? 'live' : 'unknown',
          offline ? 'Stream is offline; automatisch wachten op volgende live'
            : roomLive
              ? 'Chaturbate bevestigt LIVE; publieke HLS-tracks ontbreken, recorder wacht op afspeelbare bron'
              : 'Livestatus niet bevestigd: ' + describePublicStreamIssue(source) +
                '; automatische hercontrole over een minuut');
      }
    } catch (error) {
      console.error(account, 'capture or status check failed; retrying', safeErrorDetails(error));
      if (recording) {
        const failed = recording;
        recording = null;
        try { await finishAndEmail(failed, 'saved after monitor error'); }
        catch (stopError) { console.error(account, 'MP4 finalization failed', safeErrorDetails(stopError)); }
      }
      confirmedOffline = 0;
      await publish('error', 'Opnamecontrole mislukt; automatische nieuwe poging over een minuut');
    }
    if (!signal.aborted) {
      const deadline = Date.now() + nextPollDelay(pollStarted, Date.now(), intervalMs);
      while (!signal.aborted && Date.now() < deadline) {
        await Promise.race([sleep(Math.min(2500, deadline - Date.now())), abort]);
        if (signal.aborted) break;
        if (recording && await requestStop(account)) {
          pendingManualStop = true;
          break;
        }
      }
    }
  }
  if (recording) {
    await publish('uploading', 'Recorder wordt herstart; huidige MP4 wordt afgerond');
    try {
      const result = await finishAndEmail(recording, 'completed on worker shutdown');
      await publish(result.emailed ? 'offline' : 'error', result.emailed ? 'Opname per e-mail verstuurd; recorder herstart' : 'MP4 veilig opgeslagen, maar e-mail is niet bevestigd');
    } catch {
      await publish('error', 'Huidige MP4 kon niet worden afgerond tijdens herstart');
    }
  }
}
