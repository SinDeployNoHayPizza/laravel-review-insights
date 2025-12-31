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
        $status = 'healthy';
        $services = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'queue' => $this->checkQueue(),
            'ai_gateway' => $this->checkAiGateway(),
        ];

        $hasErrors = false;
        $servicesStatus = [];

        foreach ($services as $name => $service) {
            $isHealthy = $service['status'] === 'ok';
            $hasErrors = $hasErrors || !$isHealthy;
            $servicesStatus[$name] = $isHealthy ? 'connected' : 'error';
        }

        // AI gateway uses "available" instead of "connected"
        if (isset($servicesStatus['ai_gateway']) && $servicesStatus['ai_gateway'] === 'connected') {
            $servicesStatus['ai_gateway'] = 'available';
        }

        if ($hasErrors) {
            $status = 'degraded';
        }

        return response()->json([
            'status' => $status,
            'timestamp' => now()->toIso8601String(),
            'services' => $servicesStatus,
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

    /**
     * Check AI gateway availability.
     */
    private function checkAiGateway(): array
    {
        try {
            // Check if Gemini service is available
            $geminiKey = config('services.gemini.api_key');
            if (empty($geminiKey)) {
                return ['status' => 'error', 'message' => 'Gemini API key not configured'];
            }
            
            return ['status' => 'ok', 'message' => 'AI Gateway available'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}