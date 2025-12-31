<?php

namespace App\Agents;

use App\Jobs\GenerateEmbeddingJob;
use App\Models\Business;
use App\Models\Review;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ReviewCollector
{
    /**
     * Collect and store a review.
     *
     * @param  array  $data
     * @param  int  $businessId
     * @return Review
     */
    public function collect(array $data, int $businessId): Review
    {
        // Validate business belongs to user (should be done in controller)
        $business = Business::findOrFail($businessId);

        // Validate review data
        $validated = $this->validate($data);

        // Create review
        $review = Review::create([
            'business_id' => $businessId,
            'text' => $validated['text'],
            'rating' => $validated['rating'],
            'metadata' => $validated['metadata'] ?? null,
        ]);

        // Dispatch embedding generation job
        GenerateEmbeddingJob::dispatch($review->id);

        Log::info('Review collected and embedding job dispatched', [
            'review_id' => $review->id,
            'business_id' => $businessId,
        ]);

        return $review;
    }

    /**
     * Validate review data.
     *
     * @param  array  $data
     * @return array
     */
    private function validate(array $data): array
    {
        $validator = Validator::make($data, [
            'text' => ['required', 'string', 'min:10', 'max:5000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'metadata' => ['sometimes', 'array'],
        ]);

        return $validator->validated();
    }
}


