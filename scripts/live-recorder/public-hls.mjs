/**
 * Discover the publicly accessible Chaturbate HLS media tracks using yt-dlp.
 * No Chaturbate API token, authentication bypass, cookies, or credentials.
 * Never print or persist the signed URLs; they can contain short-lived tokens.
 */
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const exec = promisify(execFile);
const SAFE_HOSTS = ['mmcdn.com', 'highwebmedia.com', 'chaturbate.com'];

export function parsePublicMediaUrls(stdout) {
  const lines = String(stdout || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
  if (lines.length < 1 || lines.length > 3) return [];
  const urls = [];
  for (const line of lines) {
    try {
      const u = new URL(line);
      const host = u.hostname.toLowerCase();
      if (u.protocol !== 'https:' || !SAFE_HOSTS.some(h => host === h || host.endsWith('.' + h))) return [];
      urls.push(line);
    } catch { return []; }
  }
  return urls;
}

export function hlsFfmpegArgs(urls) {
  if (!Array.isArray(urls) || urls.length < 2 || !parsePublicMediaUrls(urls.join('\n')).length) {
    throw new Error('Expected separate public HLS video and audio tracks');
  }
  return [
    '-hide_banner', '-loglevel', 'warning', '-nostdin',
    // Keep both inputs on the source clock; opening each live playlist can
    // select a different first segment. Resetting each input loses that offset.
    '-copyts',
    '-rw_timeout', '15000000', '-i', urls[0],
    '-rw_timeout', '15000000', '-i', urls[1],
    '-map', '0:v:0', '-map', '1:a:0',
    '-c:v', 'copy', '-c:a', 'copy',
    '-bsf:a', 'aac_adtstoasc',
    // Shift the combined output once, and retain track offsets in the MP4.
    '-avoid_negative_ts', 'make_zero',
    '-movflags', '+frag_keyframe+empty_moov+delay_moov+default_base_moof',
    '-f', 'mp4', 'pipe:1',
  ];
}


/**
 * Fast public room-state check, independent of yt-dlp/HLS discovery.
 * This lets the dashboard show a confirmed live room even if recording
 * tracks are unavailable or the media extractor is slow.
 */
export async function probePublicRoom(account, fetchPage = fetch) {
  if (!/^[a-z0-9_]{1,40}$/.test(account)) throw new Error('Invalid account');
  try {
    const response = await fetchPage('https://chaturbate.com/' + account + '/', {
      headers: {
        'User-Agent': 'Mozilla/5.0 (compatible; SmartDeskLiveStatus/1.0)',
        Accept: 'text/html',
      },
      signal: AbortSignal.timeout(8000),
    });
    if (response.status === 404) return { kind: 'offline', detail: 'Chaturbate-profiel niet gevonden' };
    if (response.status === 429 || response.status === 403) {
      return { kind: 'unknown', detail: 'Chaturbate beperkt de openbare statuscontrole (HTTP ' + response.status + ')' };
    }
    if (!response.ok) return { kind: 'unknown', detail: 'Openbare profielcontrole HTTP ' + response.status };
    const page = await response.text();
    const status = page.match(/["']?room_status["']?\s*:\s*["'](public|private|group|offline|hidden|away)["']/i)?.[1]?.toLowerCase();
    const liveFlag = /["']?is_live["']?\s*:\s*true/i.test(page) ||
      /["']?is_online["']?\s*:\s*true/i.test(page);
    if (['public', 'private', 'group'].includes(status) || liveFlag) {
      return { kind: 'live', detail: 'Chaturbate bevestigt dat de kamer LIVE is' };
    }
    // Chaturbate pages can contain generic "offline" copy even for a live
    // room (for example in client-side fallback markup). Never infer OFFLINE
    // from generic page text or "hidden"; require the explicit room_status.
    if (status === 'offline') {
      return { kind: 'offline', detail: 'Chaturbate room_status is expliciet offline' };
    }
    return { kind: 'unknown', detail: 'Geen expliciete openbare LIVE/OFFLINE-status gevonden' };
  } catch (error) {
    return {
      kind: 'unknown',
      detail: /timeout|timed out|ETIMEDOUT/i.test(String(error?.message || error))
        ? 'Openbare statuscontrole time-out' : 'Openbare profielpagina niet bereikbaar',
    };
  }
}

export async function findPublicMedia(account, run = exec, fetchPage = fetch) {
  if (!/^[a-z0-9_]{1,40}$/.test(account)) throw new Error('Invalid account');

  let extractorError = null;
  try {
    const { stdout } = await run('yt-dlp', [
      '--no-config', '--no-playlist', '--no-warnings', '--no-progress', '--get-url',
      '-f', 'bv*+ba/b', '--socket-timeout', '12', '--retries', '0', '--extractor-retries', '0',
      'https://chaturbate.com/' + account + '/',
    ], { timeout: 30000, maxBuffer: 128 * 1024 });
    const urls = parsePublicMediaUrls(stdout);
    if (urls.length >= 2) return { kind: 'live', urls, roomLive: true, detail: 'Publieke HLS-video en audio gevonden' };
  } catch (error) {
    extractorError = error;
  }

  // Always inspect the public room page when yt-dlp did not return playable
  // tracks, including successful-but-empty extractor responses. This keeps
  // a live room from being mislabeled UNKNOWN merely because HLS is hidden.
  let pageFailure = null;
  try {
    const response = await fetchPage('https://chaturbate.com/' + account + '/', {
      headers: { 'User-Agent': 'Mozilla/5.0 (compatible; SmartDeskLiveStatus/1.0)', Accept: 'text/html' },
      signal: AbortSignal.timeout(8000),
    });
    if (!response.ok) {
      pageFailure = 'HTTP ' + response.status;
    } else {
      const page = await response.text();
      const roomStatus = page.match(/room_status\\?"?\s*:\s*\\?"?(public|private|group|offline|hidden|away)\\?"?/i)?.[1]?.toLowerCase();
      const liveFlag = /is_live\\?"?\s*:\s*true/i.test(page) || /is_online\\?"?\s*:\s*true/i.test(page);
      // Generic offline text also appears in fallback markup; only trust
      // an explicit room_status=offline field.
      if (roomStatus === 'offline') {
        return { kind: 'offline', roomLive: false, detail: 'Chaturbate room_status is expliciet offline' };
      }
      if (['public', 'private', 'group'].includes(roomStatus) || liveFlag) {
        return {
          kind: 'unknown',
          roomLive: true,
          detail: 'Chaturbate bevestigt LIVE, maar publieke HLS-video/audio is niet beschikbaar',
        };
      }
      if (roomStatus === 'away') {
        return { kind: 'unknown', roomLive: false, detail: 'Chaturbate-kamer staat op afwezig; offline niet bevestigd' };
      }
    }
  } catch (error) {
    pageFailure = /timeout|timed out|ETIMEDOUT/i.test(String(error?.message || error))
      ? 'time-out' : 'openbare profielpagina niet bereikbaar';
  }

  // Never expose stderr: yt-dlp and FFmpeg can include signed media URLs.
  const stderr = String(extractorError?.stderr || '');
  const reason = /403|forbidden/i.test(stderr) || pageFailure === 'HTTP 403' ? 'HTTP 403'
    : /429|too many requests/i.test(stderr) || pageFailure === 'HTTP 429' ? 'HTTP 429'
      : /404|not found/i.test(stderr) || pageFailure === 'HTTP 404' ? 'HTTP 404'
        : /timeout|timed out|ETIMEDOUT/i.test(stderr) || pageFailure === 'time-out' ? 'time-out'
          : pageFailure || (extractorError ? 'geen toegang tot publieke HLS-bron' : 'geen afzonderlijke publieke video- en audiotracks gevonden');
  const explicitlyOffline = /offline|not broadcasting|not online/i.test(stderr) &&
    !/403|429|forbidden|too many requests/i.test(stderr);
  return {
    kind: explicitlyOffline ? 'offline' : 'unknown',
    roomLive: false,
    detail: 'HLS-controle: ' + reason,
  };
}
