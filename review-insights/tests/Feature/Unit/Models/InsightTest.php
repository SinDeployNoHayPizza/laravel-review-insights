<?php

use App\Models\Insight;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('insight belongs to review', function () {
    $review = Review::factory()->create();
    $insight = Insight::factory()->create(['review_id' => $review->id]);

    expect($insight->review)->toBeInstanceOf(Review::class);
    expect($insight->review->id)->toBe($review->id);
});

test('insight sentiment is cast to array', function () {
    $insight = Insight::factory()->create([
        'sentiment' => ['label' => 'positive', 'score' => 0.9, 'confidence' => 0.95],
    ]);

    expect($insight->sentiment)->toBeArray();
    expect($insight->sentiment['label'])->toBe('positive');
});

test('insight themes is cast to array', function () {
    $insight = Insight::factory()->create([
        'themes' => ['service', 'quality', 'price'],
    ]);

    expect($insight->themes)->toBeArray();
    expect($insight->themes)->toHaveCount(3);
});
