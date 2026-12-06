<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_QRIS = 'qris';
    public const METHOD_CASH_ON_SITE = 'cash_on_site';
    public const METHOD_MIDTRANS = 'midtrans';

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'uuid',
        'invoice_number',
        'booking_id',
        'payment_method',
        'payment_channel',
        'amount',
        'status',
        'proof_file',
        'midtrans_order_id',
        'midtrans_snap_token',
        'gateway_payload',
        'paid_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_payload' => 'array',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            if (empty($payment->uuid)) {
                $payment->uuid = (string) Str::ulid();
            }
        });
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            self::METHOD_BANK_TRANSFER => 'Transfer Bank',
            self::METHOD_QRIS => 'QRIS',
            self::METHOD_CASH_ON_SITE => 'Bayar di Lokasi',
            self::METHOD_MIDTRANS => 'Payment Gateway (Midtrans)',
            default => ucfirst($this->payment_method),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID => 'Belum Dibayar',
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Lunas',
            self::STATUS_FAILED => 'Gagal / Ditolak',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            self::STATUS_REFUNDED => 'Dikembalikan',
            default => ucfirst($this->status),
        };
    }
}
