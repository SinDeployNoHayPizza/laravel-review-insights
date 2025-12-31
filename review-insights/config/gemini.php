<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Gemini API Key
    |--------------------------------------------------------------------------
    |
    | Your Gemini API key from Google AI Studio.
    | Get it from: https://makersuite.google.com/app/apikey
    |
    */

    'api_key' => env('GEMINI_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Default Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for text generation.
    | Available models: gemini-pro, gemini-pro-vision, gemini-1.5-flash, etc.
    |
    */

    'default_model' => env('GEMINI_MODEL_ANALYSIS', 'gemini-2.5-flash-lite'),

    /*
    |--------------------------------------------------------------------------
    | Embedding Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for text embeddings.
    |
    */

    'embedding_model' => env('GEMINI_MODEL_EMBEDDING', 'gemini-embedding-001'),

    /*
    |--------------------------------------------------------------------------
    | Default Generation Config
    |--------------------------------------------------------------------------
    |
    | Default configuration for text generation.
    |
    */

    'generation_config' => [
        'temperature' => 0.7,
        'top_p' => 0.8,
        'top_k' => 40,
        'max_output_tokens' => 8192,
    ],

    /*
    |--------------------------------------------------------------------------
    | Safety Settings
    |--------------------------------------------------------------------------
    |
    | Default safety settings for content generation.
    |
    */

    'safety_settings' => [
        [
            'category' => 'HARM_CATEGORY_HARASSMENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_HATE_SPEECH',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
        [
            'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
        ],
    ],
];