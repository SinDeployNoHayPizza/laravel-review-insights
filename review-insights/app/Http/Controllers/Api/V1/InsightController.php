<?php

namespace App\Http\Controllers\Api\V1;

use App\Agents\InsightEvaluator;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\FilterInsightRequest;
use App\Http\Requests\Api\V1\GenerateInsightRequest;
use App\Http\Resources\Api\V1\InsightResource;
use App\Jobs\GenerateInsightJob;
use App\Models\Business;
use App\Models\Insight;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\StreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InsightController extends Controller
{
    public function __construct(
        private readonly InsightEvaluator $insightEvaluator
    ) {
    }

    /**
     * Generate insight synchronously.
     */
    public function generate(GenerateInsightRequest $request): JsonResponse
    {
        $user = $request->user();
        $reviewId = $request->validated()['review_id'];

        // Verify review belongs to user
        $review = Review::whereHas('business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->findOrFail($reviewId);

        try {
            $insight = $this->insightEvaluator->evaluate($review);

            return (new InsightResource($insight))
                ->response()
                ->setStatusCode(201);
        } catch (\Exception $e) {
            Log::error('Error generating insight', [
                'review_id' => $reviewId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => [
                    'message' => 'Error generating insight',
                    'code' => 'INSIGHT_ERROR',
                ],
            ], 500);
        }
    }

    /**
     * Generate insight with streaming.
     */
    public function generateStream(GenerateInsightRequest $request): StreamedResponse
    {
        $user = $request->user();
        $reviewId = $request->validated()['review_id'];

        // Verify review belongs to user
        $review = Review::whereHas('business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->findOrFail($reviewId);

        return response()->stream(function () use ($review) {
            try {
                $prompt = "Analyze this review: {$review->text}\nRating: {$review->rating}/5";
                $stream = app(\App\Services\GeminiService::class)->streamAnalysis($prompt);

                foreach ($stream as $chunk) {
                    echo "data: ".json_encode(['chunk' => $chunk])."\n\n";
                    ob_flush();
                    flush();
                }

                // After streaming, generate and save insight
                $insight = $this->insightEvaluator->evaluate($review);
                echo "data: ".json_encode(['insight' => new InsightResource($insight)])."\n\n";
                echo "data: ".json_encode(['done' => true])."\n\n";
                ob_flush();
                flush();
            } catch (\Exception $e) {
                Log::error('Error in insight stream', [
                    'review_id' => $review->id,
                    'error' => $e->getMessage(),
                ]);

                echo "data: ".json_encode([
                    'error' => [
                        'message' => 'Error generating insight',
                        'code' => 'INSIGHT_ERROR',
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
     * Display a listing of insights.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Insight::whereHas('review.business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('review');

        // Apply filters
        if ($request->has('sentiment')) {
            $query->whereJsonContains('sentiment->label', $request->sentiment);
        }

        if ($request->has('theme')) {
            $query->whereJsonContains('themes', $request->theme);
        }

        if ($request->has('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $perPage = $request->get('per_page', 15);
        $insights = $query->latest()->paginate($perPage);

        return InsightResource::collection($insights);
    }

    /**
     * Display the specified insight.
     */
    public function show(Request $request, int $id): InsightResource
    {
        $user = $request->user();

        $insight = Insight::whereHas('review.business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with('review')
            ->findOrFail($id);

        return new InsightResource($insight);
    }

    /**
     * Get executive summary of insights.
     */
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        $insights = Insight::whereHas('review.business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->get();

        $totalInsights = $insights->count();
        $sentimentCounts = $insights->groupBy('sentiment.label')->map->count();
        $allThemes = $insights->pluck('themes')->flatten()->countBy()->sortDesc()->take(10);

        // Generate summary text from top insights
        $topInsights = $insights->sortByDesc(function ($insight) {
            return $insight->sentiment['confidence'] ?? 0;
        })->take(5);

        $summaryText = $topInsights->pluck('summary')->implode(' ');

        return response()->json([
            'total_insights' => $totalInsights,
            'sentiment_distribution' => $sentimentCounts,
            'top_themes' => $allThemes,
            'executive_summary' => substr($summaryText, 0, 500),
            'average_confidence' => $insights->avg(function ($insight) {
                return $insight->sentiment['confidence'] ?? 0;
            }),
        ]);
    }
}
