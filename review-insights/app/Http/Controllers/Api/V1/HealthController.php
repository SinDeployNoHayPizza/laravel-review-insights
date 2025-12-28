<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    /**
     * Health check endpoint.
     */
    public function check(): JsonResponse
    {
        $status = 'ok';
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'queue' => $this->checkQueue(),
        ];

        $hasErrors = in_array(false, $checks, true);

        if ($hasErrors) {
            $status = 'degraded';
        }

        return response()->json([
            'status' => $status,
            'timestamp' => now()->toIso8601String(),
            'checks' => $checks,
        ], $hasErrors ? 503 : 200);
    }

    /**
     * Check database connection.
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'ok', 'message' => 'Database connection successful'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Check cache connection.
     */
    private function checkCache(): array
    {
        try {
            $driver = config('cache.default');
            if ($driver === 'redis') {
                Redis::connection()->ping();
            }
            return ['status' => 'ok', 'message' => 'Cache connection successful', 'driver' => $driver];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Check queue connection.
     */
    private function checkQueue(): array
    {
        try {
            $driver = config('queue.default');
            return ['status' => 'ok', 'message' => 'Queue configured', 'driver' => $driver];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
