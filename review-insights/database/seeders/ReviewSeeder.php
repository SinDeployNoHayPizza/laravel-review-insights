<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $businesses = Business::all();

        foreach ($businesses as $business) {
            // Create at least 10 reviews per business
            Review::factory()
                ->count(10)
                ->create([
                    'business_id' => $business->id,
                    'metadata' => [
                        'author' => fake()->name(),
                        'date' => fake()->dateTimeThisYear()->format('Y-m-d'),
                    ],
                ]);
        }
    }
}
