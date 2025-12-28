<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'business_id' => $this->business_id,
            'text' => $this->text,
            'rating' => $this->rating,
            'metadata' => $this->metadata,
            'processed_at' => $this->processed_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'embedding' => $this->whenLoaded('embedding', fn () => [
                'id' => $this->embedding->id,
                'dimension' => $this->embedding->dimension,
                'model' => $this->embedding->model,
            ]),
            'insight' => $this->whenLoaded('insight', fn () => [
                'id' => $this->insight->id,
                'sentiment' => $this->insight->sentiment,
                'summary' => $this->insight->summary,
            ]),
        ];
    }
}
