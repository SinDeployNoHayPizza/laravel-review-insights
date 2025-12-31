<?php

namespace App\Agents;

use App\Models\Insight;
use App\Models\Review;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class InsightEvaluator
{
    public function __construct(
        private readonly GeminiService $geminiService
    ) {
    }

    /**
     * Generate insight for a review.
     *
     * @param  Review  $review
     * @return Insight
     */
    public function evaluate(Review $review): Insight
    {
        // Check cache first
        $cacheKey = $this->getCacheKey($review->id);
        $cachedInsight = Cache::get($cacheKey);

        if ($cachedInsight) {
            return $this->createInsightFromCache($review, $cachedInsight);
        }

        // Generate analysis using Gemini
        $prompt = $this->buildPrompt($review);
        $analysis = $this->geminiService->generateAnalysis($prompt);

        // Parse analysis response
        $parsed = $this->parseAnalysis($analysis, $review);

        // Cache the insight
        Cache::put($cacheKey, $parsed, config('agents.insight.cache_ttl', 3600));

        // Create or update insight
        $insight = Insight::updateOrCreate(
            ['review_id' => $review->id],
            array_merge($parsed, [
                'model' => config('agents.insight.model', 'gemini-2.5-flash-lite'),
                'provider' => 'gemini',
            ])
        );

        return $insight;
    }

    /**
     * Build prompt for analysis.
     *
     * @param  Review  $review
     * @return string
     */
    private function buildPrompt(Review $review): string
    {
        return "Analyze the following review and provide:
1. Sentiment: positive, negative, or neutral (with confidence score 0-1)
2. Themes: List of main topics/categories (max 10)
3. Summary: Brief executive summary (max 500 characters)
4. Metrics: polarity (-1 to 1) and intensity (0 to 1)

Review text: {$review->text}
Rating: {$review->rating}/5

Respond in JSON format:
{
  \"sentiment\": {\"label\": \"positive\", \"score\": 0.9, \"confidence\": 0.95},
  \"themes\": [\"service\", \"quality\"],
  \"summary\": \"Brief summary here\",
  \"metrics\": {\"polarity\": 0.8, \"intensity\": 0.7}
}";
    }

    /**
     * Parse analysis response.
     *
     * @param  string  $analysis
     * @param  Review  $review
     * @return array
     */
    private function parseAnalysis(string $analysis, Review $review): array
    {
        // Try to extract JSON from response
        $json = $this->extractJson($analysis);

        if (! $json) {
            // Fallback parsing
            return $this->fallbackParse($analysis, $review);
        }

        return [
            'sentiment' => $json['sentiment'] ?? $this->defaultSentiment($review),
            'themes' => $json['themes'] ?? [],
            'summary' => $json['summary'] ?? substr($review->text, 0, 500),
            'metrics' => $json['metrics'] ?? $this->defaultMetrics($review),
        ];
    }

    /**
     * Extract JSON from text.
     *
     * @param  string  $text
     * @return array|null
     */
    private function extractJson(string $text): ?array
    {
        // Try to find JSON in the text
        if (preg_match('/\{[^}]+\}/s', $text, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Fallback parsing if JSON extraction fails.
     *
     * @param  string  $analysis
     * @param  Review  $review
     * @return array
     */
    private function fallbackParse(string $analysis, Review $review): array
    {
        return [
            'sentiment' => $this->defaultSentiment($review),
            'themes' => ['general'],
            'summary' => substr($analysis, 0, 500) ?: substr($review->text, 0, 500),
            'metrics' => $this->defaultMetrics($review),
        ];
    }

    /**
     * Default sentiment based on rating.
     *
     * @param  Review  $review
     * @return array
     */
    private function defaultSentiment(Review $review): array
    {
        $label = match (true) {
            $review->rating >= 4 => 'positive',
            $review->rating <= 2 => 'negative',
            default => 'neutral',
        };

        $score = ($review->rating - 1) / 4; // Normalize 1-5 to 0-1

        return [
            'label' => $label,
            'score' => $score,
            'confidence' => 0.7,
        ];
    }

    /**
     * Default metrics based on rating.
     *
     * @param  Review  $review
     * @return array
     */
    private function defaultMetrics(Review $review): array
    {
        return [
            'polarity' => (($review->rating - 3) / 2), // -1 to 1
            'intensity' => abs($review->rating - 3) / 2, // 0 to 1
        ];
    }

    /**
     * Get cache key for review.
     *
     * @param  int  $reviewId
     * @return string
     */
    private function getCacheKey(int $reviewId): string
    {
        return "insight:review:{$reviewId}";
    }

    /**
     * Create insight from cache.
     *
     * @param  Review  $review
     * @param  array  $cachedData
     * @return Insight
     */
    private function createInsightFromCache(Review $review, array $cachedData): Insight
    {
        return Insight::updateOrCreate(
            ['review_id' => $review->id],
            array_merge($cachedData, [
                'model' => config('agents.insight.model', 'gemini-2.5-flash-lite'),
                'provider' => 'gemini',
            ])
        );
    }
}


