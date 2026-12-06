<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    protected $fillable = [
        'gor_id',
        'start_time',
        'end_time',
        'label',
        'is_peak_hour',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_peak_hour' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function gor(): BelongsTo
    {
        return $this->belongsTo(Gor::class);
    }

    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
