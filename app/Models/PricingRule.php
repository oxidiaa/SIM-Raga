<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingRule extends Model
{
    protected $fillable = [
        'court_id',
        'name',
        'day_type',
        'start_time',
        'end_time',
        'price_per_hour',
        'extra_fee',
        'discount_percent',
        'priority',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'decimal:2',
            'extra_fee' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'priority' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
