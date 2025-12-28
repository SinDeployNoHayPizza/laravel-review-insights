<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'text' => fake()->realText(500),
            'rating' => fake()->numberBetween(1, 5),
            'metadata' => [
                'author' => fake()->name(),
                'date' => fake()->dateTimeThisYear()->format('Y-m-d'),
            ],
            'processed_at' => fake()->optional()->dateTimeThisYear(),
        ];
    }
}
