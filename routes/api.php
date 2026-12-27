<?php

use App\Http\Controllers\LiveRecorderIngestController;
use Illuminate\Support\Facades\Route;

/**
 * Machine-to-machine ingest only; these routes never return recordings.
 * Authentication is enforced by the controller with a 32+ character bearer
 * secret. Do not attach Laravel's cache-backed throttle middleware here:
 * recorder status must keep working while MySQL/cache is unavailable.
 */
Route::prefix('internal/live-recordings')->group(function (): void {
    Route::get('/accounts', [LiveRecorderIngestController::class, 'accounts']);
    Route::post('/{account}/status', [LiveRecorderIngestController::class, 'status']);
    Route::get('/{account}/control', [LiveRecorderIngestController::class, 'control']);
    Route::post('/{account}/archive-email', [LiveRecorderIngestController::class, 'archiveEmail']);
});
