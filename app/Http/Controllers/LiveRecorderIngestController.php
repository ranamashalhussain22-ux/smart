<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LiveRecorderIngestController extends Controller
{
    private const ACCOUNTS = ['knock1knock', 'emyii', 'cutefacebigass', 'cleopatra_sinns', 'bamby_baby', 'wasianbby', 'miaside', 'ricasashaa', 'julesxdann', 'leo_kitty', 'ms_dira', 'villanelle_l', 'denobluora', 'kyrrax23'];
    private const CHUNK_BYTES = 2 * 1024 * 1024;
    private const MAX_PARTS = 15000;

    private function authorizeWorker(Request $request, string $account): void
    {
        abort_unless(in_array($account, self::ACCOUNTS, true), 404);
        $configured = (string) config('live_recorder.secret');
        $given = (string) ($request->bearerToken() ?? '');
        abort_unless(strlen($configured) >= 32 && hash_equals($configured, $given), 403);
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

    public function begin(Request $request, string $account): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        $validated = $request->validate([
            'filename' => ['required', 'regex:/^[A-Za-z0-9_.-]+\.mp4$/D', 'max:180'],
        ]);

        $uploadId = (string) Str::uuid();
        $directory = "live-recording-uploads/{$account}/{$uploadId}";
        Storage::disk('local')->put(
            "{$directory}/meta.json",
            json_encode(['filename' => $validated['filename']], JSON_THROW_ON_ERROR)
        );

        return response()->json(['id' => $uploadId], 201);
    }

    public function part(Request $request, string $account, string $upload, string $index): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        abort_unless(ctype_digit($index) && (int) $index < self::MAX_PARTS, 404);
        $directory = "live-recording-uploads/{$account}/{$upload}";
        abort_unless(Storage::disk('local')->exists("{$directory}/meta.json"), 404);

        $bytes = $request->getContent();
        abort_unless(strlen($bytes) > 0 && strlen($bytes) <= self::CHUNK_BYTES, 413);
        abort_unless(Storage::disk('local')->put("{$directory}/{$index}.chunk", $bytes), 500);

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
            'De originele MP4 is ongewijzigd bewaard. De ZIP is opgeslagen zonder hercompressie.',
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
        } catch (\\Throwable $exception) {
            report(new \\RuntimeException('Brevo archive email request failed: ' . $exception->getMessage(), 0, $exception));
            abort(502, 'Brevo kon de opname-e-mail niet bereiken.');
        }

        if (! $response->successful()) {
            report(new \\RuntimeException('Brevo archive email rejected with HTTP ' . $response->status()));
            abort(502, 'Brevo heeft de opname-e-mail geweigerd.');
        }

        $messageId = (string) ($response->json('messageId') ?? '');
        if ($messageId === '') {
            report(new \\RuntimeException('Brevo accepted the request without returning a message ID.'));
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

    public function complete(Request $request, string $account, string $upload): JsonResponse
    {
        $this->authorizeWorker($request, $account);
        $validated = $request->validate([
            'parts' => ['required', 'integer', 'min:1', 'max:'.self::MAX_PARTS],
            'bytes' => ['required', 'integer', 'min:1', 'max:32212254720'],
        ]);

        $disk = Storage::disk('local');
        $directory = "live-recording-uploads/{$account}/{$upload}";
        abort_unless($disk->exists("{$directory}/meta.json"), 404);
        $meta = json_decode((string) $disk->get("{$directory}/meta.json"), true);
        abort_unless(is_array($meta) && preg_match('/^[A-Za-z0-9_.-]+\.mp4$/D', (string) ($meta['filename'] ?? '')), 422);

        $target = "live-recordings/{$account}/{$meta['filename']}";
        if ($disk->exists($target)) {
            // A retry after completion must not overwrite an existing private recording.
            return response()->json(['ok' => true, 'already_exists' => true]);
        }

        // Reject incomplete uploads before writing the destination.
        for ($i = 0; $i < $validated['parts']; $i++) {
            abort_unless($disk->exists("{$directory}/{$i}.chunk"), 409);
        }

        $temporary = "{$directory}/finished.partial";
        $output = fopen($disk->path($temporary), 'wb');
        abort_unless($output !== false, 500);
        $bytesWritten = 0;
        try {
            for ($i = 0; $i < $validated['parts']; $i++) {
                $source = $disk->readStream("{$directory}/{$i}.chunk");
                if ($source === false) {
                    abort(409);
                }
                try {
                    $written = stream_copy_to_stream($source, $output);
                    abort_unless($written !== false, 500);
                    $bytesWritten += $written;
                } finally {
                    fclose($source);
                }
            }
        } finally {
            fclose($output);
        }

        abort_unless($bytesWritten === (int) $validated['bytes'], 422);
        $disk->makeDirectory("live-recordings/{$account}");

        // Staging and recordings may live on different Railway filesystem mounts.
        // Copy to a temporary filename INSIDE the recordings volume, then atomically
        // rename within that same volume. Never serve files with .partial extension.
        $incoming = "live-recordings/{$account}/{$upload}.incoming";
        $stream = $disk->readStream($temporary);
        abort_unless($stream !== false, 500);
        try {
            abort_unless($disk->writeStream($incoming, $stream), 500);
        } finally {
            fclose($stream);
        }
        abort_unless($disk->move($incoming, $target), 500);
        $disk->deleteDirectory($directory);

        return response()->json(['ok' => true, 'filename' => $meta['filename']]);
    }
}
