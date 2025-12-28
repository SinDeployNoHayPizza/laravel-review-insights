<?php

namespace App\Jobs;

use App\Agents\EmbeddingGenerator;
use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateEmbeddingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly int $reviewId
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(EmbeddingGenerator $embeddingGenerator): void
    {
        $review = Review::find($this->reviewId);

        if (! $review) {
            Log::warning('Review not found for embedding generation', [
                'review_id' => $this->reviewId,
            ]);

            return;
        }

        try {
            $embeddingGenerator->generate($review);
        } catch (\Exception $e) {
            Log::error('Error generating embedding in job', [
                'review_id' => $this->reviewId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     *
     * @return array<int>
     */
    public function backoff(): array
    {
        return [2, 4, 8]; // Exponential backoff: 2s, 4s, 8s
    }
}
