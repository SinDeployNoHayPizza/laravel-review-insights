<?php

namespace Database\Factories;

use App\Models\Embedding;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Embedding>
 */
class EmbeddingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'review_id' => Review::factory(),
            'vector' => array_fill(0, 768, fake()->randomFloat(5, -1, 1)),
            'model' => 'text-embedding-004',
            'provider' => 'gemini',
            'dimension' => 768,
        ];
    }
}
