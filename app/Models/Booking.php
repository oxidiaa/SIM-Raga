<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'uuid',
        'booking_code',
        'access_token',
        'user_id',
        'gor_id',
        'customer_name',
        'customer_whatsapp',
        'customer_email',
        'activity_type',
        'participant_count',
        'notes',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'subtotal',
        'discount_amount',
        'extra_fee_amount',
        'total_amount',
        'status',
        'payment_deadline',
        'checked_in_at',
        'checked_in_by',
        'cancelled_at',
        'cancellation_reason',
        'approved_at',
        'approved_by',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'payment_deadline' => 'datetime',
            'checked_in_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'approved_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'extra_fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'duration_hours' => 'integer',
            'participant_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->uuid)) {
                $booking->uuid = (string) Str::ulid();
            }
            if (empty($booking->access_token)) {
                $booking->access_token = Str::random(40);
            }
        });
    }

    public function receiptUrl(): string
    {
        return route('booking.show', [
            'bookingCode' => $this->booking_code,
            'token' => $this->access_token,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gor(): BelongsTo
    {
        return $this->belongsTo(Gor::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function checkedInByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isActiveReservation(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_CHECKED_IN,
            self::STATUS_COMPLETED,
        ], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_CONFIRMED => 'Disetujui',
            self::STATUS_CHECKED_IN => 'Sudah Check-In',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_CONFIRMED => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_CHECKED_IN => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_COMPLETED => 'bg-slate-100 text-slate-800 border-slate-200',
            self::STATUS_CANCELLED, self::STATUS_REJECTED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::STATUS_EXPIRED => 'bg-gray-100 text-gray-600 border-gray-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
