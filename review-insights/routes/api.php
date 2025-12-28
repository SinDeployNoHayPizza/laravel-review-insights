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

    // Reviews endpoints (will be implemented in Phase 5)
    // Embeddings endpoints (will be implemented in Phase 8)
    // Insights endpoints (will be implemented in Phase 6 and 9)
});

