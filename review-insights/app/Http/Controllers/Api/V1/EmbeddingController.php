<?php

namespace App\Http\Controllers\Api\V1;

use App\Agents\EmbeddingGenerator;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegenerateEmbeddingRequest;
use App\Http\Requests\Api\V1\UpdateEmbeddingRequest;
use App\Http\Resources\Api\V1\EmbeddingResource;
use App\Models\Business;
use App\Models\Embedding;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmbeddingController extends Controller
{
    public function __construct(
        private readonly EmbeddingGenerator $embeddingGenerator
    ) {
    }

    /**
     * Display a listing of embeddings.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Embedding::whereHas('review.business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('review')->latest();

        $perPage = $request->get('per_page', 15);
        $embeddings = $query->paginate($perPage);

        return EmbeddingResource::collection($embeddings);
    }

    /**
     * Update the specified embedding.
     */
    public function update(UpdateEmbeddingRequest $request, int $id): EmbeddingResource
    {
        $user = $request->user();

        $embedding = Embedding::whereHas('review.business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->findOrFail($id);

        $embedding->update($request->validated());

        return new EmbeddingResource($embedding->load('review'));
    }

    /**
     * Regenerate embeddings for reviews.
     */
    public function regenerate(RegenerateEmbeddingRequest $request): JsonResponse
    {
        $user = $request->user();
        $reviewIds = $request->validated()['review_ids'];

        // Verify all reviews belong to user
        $reviews = Review::whereHas('business', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->whereIn('id', $reviewIds)
            ->get();

        if ($reviews->count() !== count($reviewIds)) {
            return response()->json([
                'error' => [
                    'message' => 'Some reviews not found or do not belong to user',
                    'code' => 'REVIEW_NOT_FOUND',
                ],
            ], 404);
        }

        $regenerated = [];
        foreach ($reviews as $review) {
            $embedding = $this->embeddingGenerator->generate($review);
            $regenerated[] = $embedding->id;
        }

        return response()->json([
            'message' => 'Embeddings regenerated successfully',
            'regenerated_count' => count($regenerated),
            'embedding_ids' => $regenerated,
        ]);
    }
}
