<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Gor extends Model
{
    use SoftDeletes;

    protected $table = 'gor';

    protected $fillable = [
        'uuid',
        'code',
        'name',
        'slug',
        'address',
        'description',
        'phone',
        'email',
        'status',
        'facilities_summary',
        'maps_embed_url',
        'latitude',
        'longitude',
        'main_image',
        'gallery_images',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Gor $gor) {
            if (empty($gor->uuid)) {
                $gor->uuid = (string) Str::ulid();
            }
            if (empty($gor->slug)) {
                $gor->slug = Str::slug($gor->name);
            }
        });
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class)->orderBy('day_of_week');
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class)->orderBy('start_time');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'gor_staff')
            ->withPivot(['position', 'is_active'])
            ->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
