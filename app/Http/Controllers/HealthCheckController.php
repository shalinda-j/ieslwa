<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        try {
            $this->runChecks();

            return response()->json(['status' => 'healthy']);
        } catch (Throwable $exception) {
            Log::warning('Deep health check failed.', [
                'exception' => $exception::class,
            ]);

            return response()->json(['status' => 'unhealthy'], 503);
        }
    }

    protected function runChecks(): void
    {
        DB::select('SELECT 1');

        $cacheKey = 'health-check:'.bin2hex(random_bytes(8));
        Cache::put($cacheKey, 'ok', 10);

        if (Cache::get($cacheKey) !== 'ok') {
            throw new \RuntimeException('Cache health check failed.');
        }

        Cache::forget($cacheKey);

        $disk = Storage::disk(config('filesystems.default'));
        $storagePath = 'health-check/'.bin2hex(random_bytes(8));

        try {
            if (! $disk->put($storagePath, 'ok') || $disk->get($storagePath) !== 'ok') {
                throw new \RuntimeException('Storage health check failed.');
            }
        } finally {
            $disk->delete($storagePath);
        }
    }
}
