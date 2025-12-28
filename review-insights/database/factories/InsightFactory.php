<?php

namespace Database\Factories;

use App\Models\Insight;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Insight>
 */
class InsightFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sentiment = fake()->randomElement(['positive', 'negative', 'neutral']);
        $score = match ($sentiment) {
            'positive' => fake()->randomFloat(2, 0.7, 1.0),
            'negative' => fake()->randomFloat(2, 0.0, 0.3),
            default => fake()->randomFloat(2, 0.4, 0.6),
        };

        return [
            'review_id' => Review::factory(),
            'sentiment' => [
                'label' => $sentiment,
                'score' => $score,
                'confidence' => fake()->randomFloat(2, 0.8, 1.0),
            ],
            'themes' => fake()->randomElements(['service', 'quality', 'price', 'delivery', 'staff'], fake()->numberBetween(1, 5)),
            'summary' => fake()->sentence(20),
            'metrics' => [
                'polarity' => fake()->randomFloat(2, -1, 1),
                'intensity' => fake()->randomFloat(2, 0, 1),
            ],
            'model' => 'gemini-2.0-flash',
            'provider' => 'gemini',
        ];
    }
}
