<?php

use App\Models\Embedding;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('embedding belongs to review', function () {
    $review = Review::factory()->create();
    $embedding = Embedding::factory()->create(['review_id' => $review->id]);

    expect($embedding->review)->toBeInstanceOf(Review::class);
    expect($embedding->review->id)->toBe($review->id);
});

test('embedding vector is cast to array', function () {
    $embedding = Embedding::factory()->create([
        'vector' => [0.1, 0.2, 0.3],
    ]);

    expect($embedding->vector)->toBeArray();
    expect($embedding->vector)->toHaveCount(3);
});
