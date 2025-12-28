<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Insight extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'review_id',
        'sentiment',
        'themes',
        'summary',
        'metrics',
        'model',
        'provider',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sentiment' => 'array',
            'themes' => 'array',
            'metrics' => 'array',
        ];
    }

    /**
     * Get the review that owns the insight.
     */
    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }
}
