<?php

namespace App\Agents;

use App\Models\Embedding;
use App\Models\Review;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class EmbeddingGenerator
{
    public function __construct(
        private readonly GeminiService $geminiService
    ) {
    }

    /**
     * Generate embedding for a review.
     *
     * @param  Review  $review
     * @return Embedding
     */
    public function generate(Review $review): Embedding
    {
        // Check cache first
        $cacheKey = $this->getCacheKey($review->text);
        $cachedEmbedding = Cache::get($cacheKey);

        if ($cachedEmbedding) {
            return $this->createEmbeddingFromCache($review, $cachedEmbedding);
        }

        // Generate new embedding
        $vector = $this->geminiService->generateEmbedding($review->text);
        $dimension = count($vector);

        // Cache the embedding
        Cache::put($cacheKey, [
            'vector' => $vector,
            'dimension' => $dimension,
        ], config('agents.embedding.cache_ttl', 86400));

        // Create or update embedding
        $embedding = Embedding::updateOrCreate(
            ['review_id' => $review->id],
            [
                'vector' => $vector,
                'model' => config('agents.embedding.model', 'gemini-embedding-001'),
                'provider' => 'gemini',
                'dimension' => $dimension,
            ]
        );

        // Mark review as processed
        $review->update(['processed_at' => now()]);

        return $embedding;
    }

    /**
     * Get cache key for text.
     *
     * @param  string  $text
     * @return string
     */
    private function getCacheKey(string $text): string
    {
        return 'embedding:'.md5($text);
    }

    /**
     * Create embedding from cache.
     *
     * @param  Review  $review
     * @param  array  $cachedData
     * @return Embedding
     */
    private function createEmbeddingFromCache(Review $review, array $cachedData): Embedding
    {
        $embedding = Embedding::updateOrCreate(
            ['review_id' => $review->id],
            [
                'vector' => $cachedData['vector'],
                'model' => config('agents.embedding.model', 'gemini-embedding-001'),
                'provider' => 'gemini',
                'dimension' => $cachedData['dimension'],
            ]
        );

        $review->update(['processed_at' => now()]);

        return $embedding;
    }
}


