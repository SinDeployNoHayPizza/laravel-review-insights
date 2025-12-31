<?php

namespace App\Services;

use App\Models\Embedding;
use App\Models\Review;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SemanticSearchService
{
    public function __construct(
        private readonly GeminiService $geminiService
    ) {
    }

    /**
     * Search reviews by semantic similarity.
     *
     * @param  string  $query
     * @param  array  $filters
     * @param  int  $limit
     * @return Collection
     */
    public function search(string $query, array $filters = [], int $limit = 10): Collection
    {
        // Generate embedding for query
        $queryEmbedding = $this->getQueryEmbedding($query);

        // Build base query with filters
        $baseQuery = Review::query()
            ->whereHas('embedding')
            ->whereHas('business', function ($q) use ($filters) {
                if (isset($filters['user_id'])) {
                    $q->where('user_id', $filters['user_id']);
                }
            });

        // Apply filters
        if (isset($filters['rating_min'])) {
            $baseQuery->where('rating', '>=', $filters['rating_min']);
        }
        if (isset($filters['rating_max'])) {
            $baseQuery->where('rating', '<=', $filters['rating_max']);
        }
        if (isset($filters['date_from'])) {
            $baseQuery->where('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $baseQuery->where('created_at', '<=', $filters['date_to']);
        }

        // Get review IDs with embeddings
        $reviewIds = $baseQuery->pluck('id')->toArray();

        if (empty($reviewIds)) {
            return collect([]);
        }

        // Calculate cosine similarity for each embedding
        $similarities = $this->calculateSimilarities($queryEmbedding, $reviewIds);

        // Sort by similarity and get top results
        arsort($similarities);
        $topReviewIds = array_slice(array_keys($similarities), 0, $limit);

        // Load reviews with relationships
        return Review::whereIn('id', $topReviewIds)
            ->with(['embedding', 'insight', 'business'])
            ->get()
            ->sortBy(function ($review) use ($topReviewIds) {
                return array_search($review->id, $topReviewIds);
            })
            ->values();
    }

    /**
     * Get or generate embedding for query.
     *
     * @param  string  $query
     * @return array
     */
    private function getQueryEmbedding(string $query): array
    {
        $cacheKey = 'search:embedding:'.md5($query);

        return Cache::remember($cacheKey, 3600, function () use ($query) {
            return $this->geminiService->generateEmbedding($query);
        });
    }

    /**
     * Calculate cosine similarity between query and review embeddings.
     *
     * @param  array  $queryEmbedding
     * @param  array  $reviewIds
     * @return array
     */
    private function calculateSimilarities(array $queryEmbedding, array $reviewIds): array
    {
        $similarities = [];

        $embeddings = Embedding::whereIn('review_id', $reviewIds)
            ->get()
            ->keyBy('review_id');

        foreach ($embeddings as $reviewId => $embedding) {
            $similarity = $this->cosineSimilarity($queryEmbedding, $embedding->vector);
            $similarities[$reviewId] = $similarity;
        }

        return $similarities;
    }

    /**
     * Calculate cosine similarity between two vectors.
     *
     * @param  array  $vectorA
     * @param  array  $vectorB
     * @return float
     */
    private function cosineSimilarity(array $vectorA, array $vectorB): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        $minLength = min(count($vectorA), count($vectorB));

        for ($i = 0; $i < $minLength; $i++) {
            $dotProduct += $vectorA[$i] * $vectorB[$i];
            $normA += $vectorA[$i] * $vectorA[$i];
            $normB += $vectorB[$i] * $vectorB[$i];
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}


