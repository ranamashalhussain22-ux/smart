<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LiveArchiveS3;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LiveRecordingController extends Controller
{


    private function accounts(bool $includeDisabled = false): array
    {
        $query = DB::table('live_recorder_accounts')->orderBy('username');
        if (! $includeDisabled) $query->where('enabled', true);
        return $query->pluck('username')->all();
    }

    /** Only the existing SmartDesk admin account may access this controller. */
    private function requireAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin() === true, 403);
    }

    public function index(LiveArchiveS3 $archive): View
    {
        $this->requireAdmin();
        $accounts = $this->accounts();

        $recordings = [];
        $archiveError = null;
        if ($archive->configured()) {
            try {
                $recordings = $archive->listVideosForAccounts($accounts);
            } catch (\Throwable $exception) {
                report($exception);
                $archiveError = 'De privéopslag is tijdelijk niet bereikbaar.';
            }
        } else {
            // MP4 recordings must never fall back to Railway's local filesystem.
            $archiveError = 'S3-privéopslag is niet ingesteld; lokale MP4-opslag is uitgeschakeld.';
        }

        usort($recordings, fn (array $a, array $b) => $b['created_at'] <=> $a['created_at']);

        return view('admin.live-recordings', [
            'recordings' => $recordings,
            'accounts' => $accounts,
            'statuses' => $this->statuses($archive, $accounts),
            'archiveError' => $archiveError,
        ]);
    }

    public function status(LiveArchiveS3 $archive)
    {
        $this->requireAdmin();

        return response()->json($this->statuses($archive, $this->accounts()))->header('Cache-Control', 'private, no-store');
    }

    public function stopRecording(string $account)
    {
        $this->requireAdmin();
        abort_unless(in_array($account, $this->accounts(), true), 404);

        // The dashboard status can lag behind the recorder process. The worker is
        // authoritative: it only polls this command while a recording is active.
        // Do not reject a valid stop request based on a stale status.json snapshot.
        $command = [
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'action' => 'stop_and_save',
            'requested_at' => now()->toIso8601String(),
            'expires_at' => now()->addMinutes(2)->toIso8601String(),
        ];
        Storage::disk('local')->put(
            "live-recordings/{$account}/control.json",
            json_encode($command, JSON_THROW_ON_ERROR)
        );

        return response()->json(['ok' => true], 202);
    }

    public function addAccount(Request $request)
    {
        $this->requireAdmin();
        $value = trim((string) $request->input('account', ''));
        if ($value === '') return response()->json(['message' => 'Vul een Chaturbate-link of gebruikersnaam in.'], 422);

        if (str_contains($value, '://') || str_contains($value, 'chaturbate.com')) {
            $url = str_contains($value, '://') ? $value : 'https://' . $value;
            $parts = parse_url($url);
            $host = strtolower((string) ($parts['host'] ?? ''));
            abort_unless(in_array($host, ['chaturbate.com', 'www.chaturbate.com'], true), 422, 'Gebruik een link van chaturbate.com.');
            $segments = array_values(array_filter(explode('/', trim((string) ($parts['path'] ?? ''), '/'))));
            $value = (string) ($segments[0] ?? '');
        }

        $username = strtolower($value);
        abort_unless((bool) preg_match('/^[a-z0-9_]{1,30}$/D', $username), 422, 'Deze Chaturbate-gebruikersnaam is ongeldig.');
        DB::table('live_recorder_accounts')->updateOrInsert(
            ['username' => $username],
            ['enabled' => true, 'created_by' => auth()->id(), 'updated_at' => now(), 'created_at' => now()]
        );

        return response()->json(['ok' => true, 'account' => $username], 201);
    }

    public function removeAccount(string $account)
    {
        $this->requireAdmin();
        abort_unless((bool) preg_match('/^[a-z0-9_]{1,30}$/D', $account), 404);
        $updated = DB::table('live_recorder_accounts')->where('username', $account)->update([
            'enabled' => false,
            'updated_at' => now(),
        ]);
        abort_unless($updated > 0, 404);

        return response()->json(['ok' => true, 'account' => $account]);
    }

    public function play(Request $request, LiveArchiveS3 $archive, string $account, string $filename)
    {
        $this->requireAdmin();

        abort_unless($archive->configured(), 503, 'S3-privéopslag is niet ingesteld; lokale MP4-opslag is uitgeschakeld.');
        return $archive->streamVideo($request, $account, $filename, false, $this->storedObjectKey($request));
    }

    public function download(Request $request, LiveArchiveS3 $archive, string $account, string $filename)
    {
        $this->requireAdmin();

        abort_unless($archive->configured(), 503, 'S3-privéopslag is niet ingesteld; lokale MP4-opslag is uitgeschakeld.');
        return $archive->streamVideo($request, $account, $filename, true, $this->storedObjectKey($request));
    }

    public function destroy(Request $request, LiveArchiveS3 $archive, string $account, string $filename)
    {
        $this->requireAdmin();
        abort_unless($archive->configured(), 503, 'S3-privéopslag is niet ingesteld; lokale MP4-opslag is uitgeschakeld.');
        $archive->removeVideo($account, $filename, $this->storedObjectKey($request));

        return redirect()->route('live.index')->with('success', 'Opname verwijderd.');
    }

    private function storedObjectKey(Request $request): ?string
    {
        $encoded = $request->query('object_key');
        if (!is_string($encoded) || $encoded === '') return null;
        $padding = (4 - strlen($encoded) % 4) % 4;
        $decoded = base64_decode(strtr($encoded, '-_', '+/').str_repeat('=', $padding), true);
        abort_unless(is_string($decoded) && $decoded !== '' && !str_contains($decoded, "\\0"), 404);
        return $decoded;
    }

    private function safePath(string $account, string $filename): string
    {
        abort_unless(in_array($account, $this->accounts(true), true), 404);
        abort_unless((bool) preg_match('/^[A-Za-z0-9_.-]+\.mp4$/D', $filename), 404);

        $path = "live-recordings/{$account}/{$filename}";
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->path($path);
    }

    private function statuses(LiveArchiveS3 $archive, array $accounts): array
    {
        $data = [];
        foreach ($accounts as $account) {
            $path = "live-recordings/{$account}/status.json";
            $status = null;
            // Prefer worker status stored on the app's persistent private volume.
            // This keeps status visible when the object-store quota is exhausted.
            if (Storage::disk('local')->exists($path)) {
                $parsed = json_decode(Storage::disk('local')->get($path), true);
                if (is_array($parsed)) $status = $parsed;
            }
            if ($status === null && $archive->configured()) {
                try {
                    $status = $archive->getStatus($account);
                } catch (\Throwable $exception) {
                    report($exception);
                    $data[$account] = ['status' => 'error', 'message' => 'Privéopslag tijdelijk niet bereikbaar'];
                    continue;
                }
            }

            $updatedAt = isset($status['checked_at']) ? strtotime((string) $status['checked_at']) : false;
            if (! $updatedAt || $updatedAt < time() - 180) {
                // If the recorder has not refreshed status.json, probe the public room page.
                // Cache each result to avoid repeatedly requesting the provider on 15-second UI refreshes.
                $probe = Cache::remember('live-room-probe:'.$account, now()->addSeconds(60), function () use ($account): array {
                    try {
                        $response = Http::timeout(8)
                            ->connectTimeout(4)
                            ->withUserAgent('Mozilla/5.0 (compatible; SmartDeskLiveStatus/1.0)')
                            ->accept('text/html,application/xhtml+xml')
                            ->get('https://chaturbate.com/'.$account.'/');

                        if (! $response->successful()) {
                            return ['status' => 'unknown', 'message' => 'Bronpagina reageert niet (HTTP '.$response->status().')'];
                        }

                        $html = $response->body();

                        // Chaturbate embeds room_status in page JSON. Whitespace, key order,
                        // casing and escaped script payloads can vary between page versions.
                        // Match the actual JSON property instead of a handful of exact strings.
                        if (preg_match('/["\\\\\\']room_status["\\\\\\']\\s*:\\s*["\\\\\\'](public|private|group|away|offline|hidden|) ?["\\\\\\']/i', $html, $match)) {
                            $roomStatus = strtolower(trim($match[1]));
                            if (in_array($roomStatus, ['public', 'private', 'group', 'away'], true)) {
                                return ['status' => 'live', 'message' => 'Live bevestigd via Chaturbate ('.$roomStatus.').', 'checked_at' => gmdate('c')];
                            }
                            if (in_array($roomStatus, ['offline', 'hidden', ''], true)) {
                                return ['status' => 'offline', 'message' => 'Offline bevestigd via Chaturbate.', 'checked_at' => gmdate('c')];
                            }
                        }

                        // Some page variants expose a boolean live flag instead of room_status.
                        if (preg_match('/["\\\\\\']is_live["\\\\\\']\\s*:\\s*true/i', $html)
                            || preg_match('/["\\\\\\']is_online["\\\\\\']\\s*:\\s*true/i', $html)) {
                            return ['status' => 'live', 'message' => 'Live bevestigd via Chaturbate.', 'checked_at' => gmdate('c')];
                        }
                        if (preg_match('/["\\\\\\']is_live["\\\\\\']\\s*:\\s*false/i', $html)
                            || preg_match('/["\\\\\\']is_online["\\\\\\']\\s*:\\s*false/i', $html)
                            || stripos($html, 'is currently offline') !== false
                            || stripos($html, 'model is offline') !== false) {
                            return ['status' => 'offline', 'message' => 'Offline bevestigd via Chaturbate.', 'checked_at' => gmdate('c')];
                        }

                        return ['status' => 'unknown', 'message' => 'Chaturbate-pagina bereikbaar, maar de status staat niet in de ontvangen paginagegevens.', 'checked_at' => gmdate('c')];
                    } catch (\Throwable $exception) {
                        report($exception);
                        return ['status' => 'unknown', 'message' => 'Live-status tijdelijk niet bereikbaar'];
                    }
                });

                $probeUpdatedAt = isset($probe['checked_at']) ? strtotime((string) $probe['checked_at']) : false;
                $data[$account] = [
                    'status' => in_array($probe['status'] ?? 'unknown', ['live', 'offline'], true) ? $probe['status'] : 'unknown',
                    'checked_at' => $probeUpdatedAt ? gmdate('c', $probeUpdatedAt) : null,
                    'message' => mb_substr((string) ($probe['message'] ?? 'Status niet beschikbaar'), 0, 180),
                    'last_saved' => null,
                ];
                continue;
            }

            $state = (string) ($status['status'] ?? 'unknown');
            if (! in_array($state, ['offline', 'live', 'recording', 'uploading', 'error', 'needs_setup', 'unknown'], true)) {
                $state = 'unknown';
            }
            $data[$account] = [
                'status' => $state,
                'checked_at' => gmdate('c', $updatedAt),
                'message' => mb_substr((string) ($status['message'] ?? ''), 0, 180),
                'last_saved' => is_string($status['last_saved'] ?? null)
                    && preg_match('/^[A-Za-z0-9_.-]+\\.mp4$/D', $status['last_saved'])
                    ? $status['last_saved'] : null,
            ];
        }

        return $data;
    }
}
