<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Agents Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for AI agents used in the Review Insights API.
    |
    */

    'embedding' => [
        'model' => env('GEMINI_MODEL_EMBEDDING', 'gemini-embedding-001'),
        'dimension' => env('EMBEDDING_DIMENSION', 768),
        'cache_ttl' => env('EMBEDDING_CACHE_TTL', 86400), // 24 hours
    ],

    'insight' => [
        'model' => env('GEMINI_MODEL_ANALYSIS', 'gemini-2.5-flash-lite'),
        'model_pro' => env('GEMINI_MODEL_ANALYSIS_PRO', 'gemini-2.5-pro'),
        'cache_ttl' => env('INSIGHT_CACHE_TTL', 3600), // 1 hour
        'max_themes' => 10,
        'min_themes' => 1,
    ],

    'review' => [
        'batch_size' => env('REVIEW_BATCH_SIZE', 100),
        'min_length' => 10,
        'max_length' => 5000,
    ],

    'retry' => [
        'max_attempts' => 3,
        'backoff_multiplier' => 2, // Exponential backoff
    ],
];


