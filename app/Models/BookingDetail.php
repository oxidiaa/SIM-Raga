<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    public const SLOT_LOCKED = 'locked';
    public const SLOT_CONFIRMED = 'confirmed';
    public const SLOT_RELEASED = 'released';

    protected $fillable = [
        'booking_id',
        'court_id',
        'time_slot_id',
        'slot_date',
        'start_time',
        'end_time',
        'price',
        'slot_status',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'price' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }
}
