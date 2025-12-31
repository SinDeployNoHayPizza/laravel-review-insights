<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health check (public)
Route::get('/v1/health', [\App\Http\Controllers\Api\V1\HealthController::class, 'check']);

// Public endpoints (no authentication required)
Route::prefix('v1/public')->middleware('throttle:60,1')->group(function () {
    Route::post('/analyze', [\App\Http\Controllers\Api\V1\PublicAnalysisController::class, 'analyze']);
    Route::post('/analyze/stream', [\App\Http\Controllers\Api\V1\PublicAnalysisController::class, 'analyzeStream']);
});

// Auth endpoints (public)
Route::prefix('v1/auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
});

// Authenticated endpoints
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {
    // Auth endpoints
    Route::post('/auth/logout', [\App\Http\Controllers\Api\V1\AuthController::class, 'logout']);

    // Reviews endpoints
    Route::get('/reviews', [\App\Http\Controllers\Api\V1\ReviewController::class, 'index']);
    Route::post('/reviews', [\App\Http\Controllers\Api\V1\ReviewController::class, 'store']);
    Route::get('/reviews/{id}', [\App\Http\Controllers\Api\V1\ReviewController::class, 'show']);
    Route::post('/reviews/search', [\App\Http\Controllers\Api\V1\ReviewController::class, 'search']);
    // Embeddings endpoints
    Route::get('/embeddings', [\App\Http\Controllers\Api\V1\EmbeddingController::class, 'index']);
    Route::put('/embeddings/{id}', [\App\Http\Controllers\Api\V1\EmbeddingController::class, 'update']);
    Route::post('/embeddings/regenerate', [\App\Http\Controllers\Api\V1\EmbeddingController::class, 'regenerate']);
    // Insights endpoints (with stricter rate limiting for AI operations)
    Route::get('/insights', [\App\Http\Controllers\Api\V1\InsightController::class, 'index']);
    Route::get('/insights/{id}', [\App\Http\Controllers\Api\V1\InsightController::class, 'show']);
    Route::get('/insights/summary', [\App\Http\Controllers\Api\V1\InsightController::class, 'summary']);
    Route::middleware('throttle:30,1')->group(function () {
        Route::post('/insights/generate', [\App\Http\Controllers\Api\V1\InsightController::class, 'generate']);
        Route::post('/insights/generate/stream', [\App\Http\Controllers\Api\V1\InsightController::class, 'generateStream']);
});

// MCP (Model Context Protocol) endpoint
Route::post('/mcp/demo', function (\Illuminate\Http\Request $request) {
    // Basic MCP protocol implementation
    $server = new \App\Mcp\Servers\DemoServer();
    
    $data = $request->json();
    
    // Handle different MCP methods
    switch ($data['method'] ?? '') {
        case 'initialize':
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => [
                    'protocolVersion' => '2024-11-05',
                    'capabilities' => [
                        'tools' => [
                            'listChanged' => false
                        ]
                    ],
                    'serverInfo' => [
                        'name' => $server->name,
                        'version' => $server->version
                    ]
                ]
            ]);
            
        case 'tools/list':
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => [
                    'tools' => $server->getTools()
                ]
            ]);
            
        case 'tools/call':
            $toolName = $data['params']['name'] ?? '';
            $arguments = $data['params']['arguments'] ?? [];
            
            $result = $server->executeTool($toolName, $arguments);
            
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => $result
            ]);
            
        default:
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'error' => [
                    'code' => -32601,
                    'message' => 'Method not found'
                ]
            ]);
    }
})->name('mcp.demo');
});

