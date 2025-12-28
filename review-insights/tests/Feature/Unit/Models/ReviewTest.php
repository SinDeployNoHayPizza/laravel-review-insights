<?php

use App\Models\Business;
use App\Models\Embedding;
use App\Models\Insight;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('review belongs to business', function () {
    $business = Business::factory()->create();
    $review = Review::factory()->create(['business_id' => $business->id]);

    expect($review->business)->toBeInstanceOf(Business::class);
    expect($review->business->id)->toBe($business->id);
});

test('review has one embedding', function () {
    $review = Review::factory()->create();
    $embedding = Embedding::factory()->create(['review_id' => $review->id]);

    expect($review->embedding)->toBeInstanceOf(Embedding::class);
    expect($review->embedding->id)->toBe($embedding->id);
});

test('review has one insight', function () {
    $review = Review::factory()->create();
    $insight = Insight::factory()->create(['review_id' => $review->id]);

    expect($review->insight)->toBeInstanceOf(Insight::class);
    expect($review->insight->id)->toBe($insight->id);
});

test('review can be soft deleted', function () {
    $review = Review::factory()->create();
    $review->delete();

    expect($review->trashed())->toBeTrue();
    expect(Review::find($review->id))->toBeNull();
    expect(Review::withTrashed()->find($review->id))->not->toBeNull();
});
