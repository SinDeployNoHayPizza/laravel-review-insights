<?php

namespace App\Http\Controllers\Api\V1;

use App\Agents\ReviewCollector;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SearchReviewRequest;
use App\Http\Requests\Api\V1\StoreReviewRequest;
use App\Http\Resources\Api\V1\ReviewResource;
use App\Models\Business;
use App\Models\Review;
use App\Services\SemanticSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewCollector $reviewCollector,
        private readonly SemanticSearchService $searchService
    ) {
    }

    /**
     * Display a listing of reviews.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Review::whereHas('business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['embedding', 'insight'])
            ->latest();

        // Pagination
        $perPage = $request->get('per_page', 15);
        $reviews = $query->paginate($perPage);

        return ReviewResource::collection($reviews);
    }

    /**
     * Store a newly created review.
     */
    public function store(StoreReviewRequest $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $request->validated()['business_id'];

        // Verify business belongs to user
        $business = Business::where('id', $businessId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $review = $this->reviewCollector->collect($request->validated(), $businessId);

        return (new ReviewResource($review->load(['embedding', 'insight'])))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified review.
     */
    public function show(Request $request, int $id): ReviewResource
    {
        $user = $request->user();

        $review = Review::whereHas('business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['embedding', 'insight'])
            ->findOrFail($id);

        return new ReviewResource($review);
    }

    /**
     * Search reviews by semantic similarity.
     */
    public function search(SearchReviewRequest $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $validated = $request->validated();

        $filters = array_merge($validated, ['user_id' => $user->id]);
        $limit = $validated['limit'] ?? 10;

        $reviews = $this->searchService->search(
            $validated['query'],
            $filters,
            $limit
        );

        return ReviewResource::collection($reviews);
    }
}
