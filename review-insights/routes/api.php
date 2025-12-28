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
Route::get('/v1/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Public endpoints (no authentication required)
Route::prefix('v1/public')->group(function () {
    Route::post('/analyze', [\App\Http\Controllers\Api\V1\PublicAnalysisController::class, 'analyze']);
    Route::post('/analyze/stream', [\App\Http\Controllers\Api\V1\PublicAnalysisController::class, 'analyzeStream']);
});

// Auth endpoints (public)
Route::prefix('v1/auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
});

// Authenticated endpoints
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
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
    // Insights endpoints
    Route::post('/insights/generate', [\App\Http\Controllers\Api\V1\InsightController::class, 'generate']);
    Route::post('/insights/generate/stream', [\App\Http\Controllers\Api\V1\InsightController::class, 'generateStream']);
});

