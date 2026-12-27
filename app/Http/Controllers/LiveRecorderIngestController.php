<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class LiveRecorderIngestController extends Controller
{
    private function authorizeWorker(Request $request, string $account): void
    {
        abort_unless(DB::table('live_recorder_accounts')->where('username', $account)->exists(), 404);
        $configured = (string) config('live_recorder.secret');
        $given = (string) ($request->bearerToken() ?? '');
        abort_unless(strlen($configured) >= 32 && hash_equals($configured, $given), 403);
    }

    public function accounts(Request $request): JsonResponse
    {
        $configured = (string) config('live_recorder.secret');
        $given = (string) ($request->bearerToken() ?? '');
        abort_unless(strlen($configured) >= 32 && hash_equals($configured, $given), 403);

        $primary = (string) $request->query('worker', 'emyii');
        abort_unless(in_array($primary, ['emyii', 'knock1knock'], true), 422);
        $query = DB::table('live_recorder_accounts')->where('enabled', true)->orderBy('username');
        if ($primary === 'knock1knock') $query->where('username', 'knock1knock');
        else $query->where('username', '!=', 'knock1knock');

        return response()->json(['accounts' => $query->pluck('username')->all()])
            ->header('Cache-Control', 'no-store');
    }

    public function control(Request $request, string $account): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        $disk = Storage::disk('local');
        $path = "live-recordings/{$account}/control.json";
        if (! $disk->exists($path)) {
            return response()->json(['action' => null])->header('Cache-Control', 'no-store');
        }

        $command = json_decode((string) $disk->get($path), true);
        $expiresAt = is_array($command) ? strtotime((string) ($command['expires_at'] ?? '')) : false;
        if (! is_array($command) || ($command['action'] ?? null) !== 'stop_and_save'
            || ! is_string($command['id'] ?? null) || ! $expiresAt || $expiresAt < time()) {
            $disk->delete($path);
            return response()->json(['action' => null])->header('Cache-Control', 'no-store');
        }

        $disk->delete($path);

        return response()->json(['id' => $command['id'], 'action' => 'stop_and_save'])
            ->header('Cache-Control', 'no-store');
    }

    public function status(Request $request, string $account): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        $validated = $request->validate([
            'status' => ['required', 'in:offline,live,recording,uploading,error,needs_setup,unknown'],
            'message' => ['nullable', 'string', 'max:180'],
            'last_saved' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_.-]+\\.mp4$/D', 'max:180'],
        ]);

        Storage::disk('local')->put(
            "live-recordings/{$account}/status.json",
            json_encode([
                'status' => $validated['status'],
                'message' => $validated['message'] ?? '',
                'checked_at' => now()->toIso8601String(),
                'last_saved' => $validated['last_saved'] ?? null,
            ], JSON_THROW_ON_ERROR)
        );

        return response()->json(['ok' => true]);
    }

    public function archiveEmail(Request $request, string $account): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        $validated = $request->validate([
            'filename' => ['required', 'regex:/^[A-Za-z0-9_.-]+\\.zip$/D', 'max:180'],
            'download_url' => ['required', 'url', 'max:4096'],
            'bytes' => ['required', 'integer', 'min:1', 'max:10737418240'],
            'zip_bytes' => ['required', 'integer', 'min:1'],
        ]);

        $downloadUrl = (string) $validated['download_url'];
        abort_unless(parse_url($downloadUrl, PHP_URL_SCHEME) === 'https', 422);

        $recipient = (string) config('live_recorder.email_to');
        abort_unless(filter_var($recipient, FILTER_VALIDATE_EMAIL), 503, 'Recording email recipient is not configured.');

        // Use Brevo HTTPS API; SMTP egress from Railway has timed out.
        $apiKey = (string) config('services.brevo.api_key');
        $senderEmail = (string) config('services.brevo.from_email');
        $senderName = (string) config('services.brevo.from_name', config('mail.from.name', 'Mashal Studio'));
        abort_unless($apiKey !== '' && filter_var($senderEmail, FILTER_VALIDATE_EMAIL), 503, 'Brevo API mail delivery is not configured.');

        $expiresAt = now()->utc()->addDays(7)->format('d-m-Y H:i') . ' UTC';
        $originalMb = number_format(((int) $validated['bytes']) / 1048576, 1, ',', '.');
        $zipMb = number_format(((int) $validated['zip_bytes']) / 1048576, 1, ',', '.');
        $body = implode("\n", [
            'Je SmartDesk-liveopname is klaar.',
            '',
            'Account: ' . $account,
            'Bestand: ' . $validated['filename'],
            'Originele MP4: ' . $originalMb . ' MB',
            'Lossless ZIP: ' . $zipMb . ' MB',
            '',
            'Download de ZIP via deze beveiligde link:',
            $downloadUrl,
            '',
            'De link verloopt op: ' . $expiresAt . '.',
            'De MP4 is ongewijzigd in de ZIP opgenomen en wordt na bevestigde e-mailverzending uit de opnamelijst verwijderd.',
        ]);

        try {
            $response = Http::acceptJson()
                ->withHeaders(['api-key' => $apiKey])
                ->timeout(60)
                ->post(rtrim((string) config('services.brevo.base_url', 'https://api.brevo.com/v3'), '/') . '/smtp/email', [
                    'sender' => ['name' => $senderName, 'email' => $senderEmail],
                    'to' => [['email' => $recipient]],
                    'subject' => 'SmartDesk-opname klaar: ' . $account,
                    'textContent' => $body,
                ]);
        } catch (\Throwable $exception) {
            report(new \RuntimeException('Brevo archive email request failed: ' . $exception->getMessage(), 0, $exception));
            abort(502, 'Brevo kon de opname-e-mail niet bereiken.');
        }

        if (! $response->successful()) {
            report(new \RuntimeException('Brevo archive email rejected with HTTP ' . $response->status()));
            abort(502, 'Brevo heeft de opname-e-mail geweigerd.');
        }

        $messageId = (string) ($response->json('messageId') ?? '');
        if ($messageId === '') {
            report(new \RuntimeException('Brevo accepted the request without returning a message ID.'));
            abort(502, 'Brevo gaf geen bevestiging van de opname-e-mail terug.');
        }

        logger()->info('Live recording archive email accepted by Brevo', [
            'account' => $account,
            'filename' => $validated['filename'],
            'recipient' => $recipient,
            'message_id' => $messageId,
            'zip_bytes' => (int) $validated['zip_bytes'],
        ]);

        return response()->json(['ok' => true, 'message_id' => $messageId]);
    }

}
