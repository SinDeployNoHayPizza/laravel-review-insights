<?php

namespace App\Http\Controllers\Api\V1;

use App\Agents\EmbeddingGenerator;
use App\Agents\InsightEvaluator;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AnalyzeRequest;
use App\Models\Review;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;

class PublicAnalysisController extends Controller
{
    public function __construct(
        private readonly GeminiService $geminiService,
        private readonly EmbeddingGenerator $embeddingGenerator,
        private readonly InsightEvaluator $insightEvaluator
    ) {
    }

    /**
     * Analyze text synchronously (public endpoint, does not store data).
     */
    public function analyze(AnalyzeRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            
            // Generate embedding first
            $embedding = $this->geminiService->generateEmbedding($data['text']);
            
            // Create a temporary review instance
            $tempReview = new Review();
            $tempReview->id = 0; // Temporary ID
            $tempReview->text = $data['text'];
            $tempReview->rating = $data['rating'];

            // Generate insight using InsightEvaluator logic without persisting
            $prompt = $this->buildStreamPrompt($tempReview);
            $analysis = $this->geminiService->generateAnalysis($prompt);
            
            // Parse the analysis response
            $parsed = $this->parseAnalysis($analysis, $tempReview);

            return response()->json([
                'sentiment' => $parsed['sentiment'],
                'themes' => $parsed['themes'],
                'summary' => $parsed['summary'],
                'metrics' => $parsed['metrics'],
                'embedding_info' => [
                    'dimension' => count($embedding),
                    'sample' => array_slice($embedding, 0, 5),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error in public analysis', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => [
                    'message' => 'Error analyzing text',
                    'code' => 'ANALYSIS_ERROR',
                ],
            ], 500);
        }
    }

    /**
     * Analyze text with streaming (public endpoint, does not store data).
     */
    public function analyzeStream(AnalyzeRequest $request): StreamedResponse
    {
        $data = $request->validated();
        
        // Create a temporary review instance
        $tempReview = new Review();
        $tempReview->id = 0; // Temporary ID
        $tempReview->text = $data['text'];
        $tempReview->rating = $data['rating'];

        return response()->stream(function () use ($tempReview) {
            try {
                // Build the analysis prompt
                $prompt = $this->buildStreamPrompt($tempReview);
                
                // Stream the analysis
                $stream = $this->geminiService->streamAnalysis($prompt);
                $fullResponse = '';

                foreach ($stream as $chunk) {
                    $fullResponse .= $chunk;
                    
                    // Try to extract and send structured data as it becomes available
                    $structured = $this->extractStructuredData($fullResponse, $tempReview);
                    if ($structured) {
                        foreach ($structured as $type => $data) {
                            echo "data: ".json_encode(['type' => $type, 'data' => $data])."\n\n";
                            ob_flush();
                            flush();
                        }
                    }
                }

                // Send completion signal
                echo "data: ".json_encode(['type' => 'done', 'data' => null])."\n\n";
                ob_flush();
                flush();
            } catch (\Exception $e) {
                Log::error('Error in public analysis stream', [
                    'error' => $e->getMessage(),
                ]);

                echo "data: ".json_encode([
                    'type' => 'error',
                    'data' => [
                        'message' => 'Error analyzing text',
                        'code' => 'ANALYSIS_ERROR',
                    ],
                ])."\n\n";
                ob_flush();
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * Build prompt for streaming analysis.
     */
    private function buildStreamPrompt(Review $review): string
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
     * Extract structured data from streaming response.
     */
    private function extractStructuredData(string $response, Review $review): array
    {
        $structured = [];
        
        // Try to extract JSON from response
        $json = $this->extractJson($response);
        
        if ($json) {
            if (isset($json['sentiment'])) {
                $structured['sentiment'] = $json['sentiment'];
            }
            if (isset($json['themes'])) {
                $structured['themes'] = $json['themes'];
            }
            if (isset($json['summary'])) {
                $structured['summary'] = $json['summary'];
            }
            if (isset($json['metrics'])) {
                $structured['metrics'] = $json['metrics'];
            }
        } else {
            // Fallback if no JSON yet - send partial data
            if (strlen($response) > 100) {
                $structured['summary'] = substr($response, 0, 500);
            }
        }
        
        return $structured;
    }

    /**
     * Extract JSON from text.
     */
    private function extractJson(string $text): ?array
    {
        // Try to find JSON in text
        if (preg_match('/\{[^{}]*(?:\{[^{}]*\}[^{}]*)*\}/s', $text, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Parse analysis response.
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
     * Fallback parsing if JSON extraction fails.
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
     */
    private function defaultMetrics(Review $review): array
    {
        return [
            'polarity' => (($review->rating - 3) / 2), // -1 to 1
            'intensity' => abs($review->rating - 3) / 2, // 0 to 1
        ];
    }
}
