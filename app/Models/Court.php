<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Court extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'gor_id',
        'sport_category_id',
        'code',
        'name',
        'capacity',
        'floor_type',
        'status',
        'description',
        'image',
        'base_price',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'capacity' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Court $court) {
            if (empty($court->uuid)) {
                $court->uuid = (string) Str::ulid();
            }
        });
    }

    public function gor(): BelongsTo
    {
        return $this->belongsTo(Gor::class);
    }

    public function sportCategory(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class);
    }

    public function pricingRules(): HasMany
    {
        return $this->hasMany(PricingRule::class)->orderByDesc('priority');
    }

    public function images(): HasMany
    {
        return $this->hasMany(FacilityImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function getCoverUrlAttribute(): ?string
    {
        $path = $this->images->first()?->path ?? $this->image;

        return $path ? asset('storage/' . $path) : null;
    }

    public function pricingHistories(): HasMany
    {
        return $this->hasMany(PricingHistory::class)->latest();
    }

    public function maintenanceSchedules(): HasMany
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }

    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
