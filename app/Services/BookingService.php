<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Court;
use App\Models\MaintenanceSchedule;
use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        protected PricingService $pricingService,
        protected ActivityLogService $activityLogService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Create a booking atomically with pessimistic locking to prevent double booking.
     *
     * @throws \RuntimeException
     */
    public function createBooking(array $data, ?User $user = null): Booking
    {
        $booking = DB::transaction(function () use ($data, $user) {
            // Lock the court row so concurrent bookings for the same court serialize cleanly.
            $court = Court::with('gor')->where('id', $data['court_id'])->lockForUpdate()->firstOrFail();

            if ($court->status !== 'active' || $court->gor->status !== 'active') {
                throw new \RuntimeException('Lapangan atau GOR sedang tidak aktif.');
            }

            $date = Carbon::parse($data['booking_date'])->startOfDay();
            if ($date->lt(today())) {
                throw new \RuntimeException('Tanggal booking tidak boleh di masa lalu.');
            }

            $operatingHour = OperatingHour::where('gor_id', $court->gor_id)
                ->where('day_of_week', $date->dayOfWeek)
                ->first();

            if ($operatingHour && $operatingHour->is_closed) {
                throw new \RuntimeException('GOR tutup pada hari yang dipilih.');
            }

            $slotIds = array_values(array_unique(array_map('intval', $data['time_slot_ids'])));
            $slots = TimeSlot::where('gor_id', $court->gor_id)
                ->whereIn('id', $slotIds)
                ->active()
                ->orderBy('start_time')
                ->get();

            if ($slots->count() !== count($slotIds) || $slots->isEmpty()) {
                throw new \RuntimeException('Salah satu slot waktu tidak valid atau tidak aktif.');
            }

            // Slot harus berurutan: jam mulai + durasi yang berkesinambungan (validasi backend).
            $prevEnd = null;
            foreach ($slots as $slot) {
                if ($prevEnd !== null && $slot->start_time !== $prevEnd) {
                    throw new \RuntimeException('Slot waktu yang dipilih harus berurutan (jam mulai dan durasi berkesinambungan).');
                }
                $prevEnd = $slot->end_time;
            }

            // Expire any stale pending bookings for this court/date before checking conflicts.
            $this->releaseExpiredBookingsForDate($court->id, $date);

            // Check past time slots if booking for today.
            if ($date->isToday()) {
                $now = now();
                foreach ($slots as $slot) {
                    if (Carbon::parse($date->toDateString() . ' ' . $slot->start_time)->lte($now)) {
                        throw new \RuntimeException("Slot {$slot->label} sudah terlewat.");
                    }
                }
            }

            // Check maintenance conflicts.
            $maintenances = MaintenanceSchedule::where('court_id', $court->id)
                ->whereDate('maintenance_date', $date->toDateString())
                ->active()
                ->get();

            foreach ($slots as $slot) {
                foreach ($maintenances as $m) {
                    if ($slot->start_time < $m->end_time && $slot->end_time > $m->start_time) {
                        throw new \RuntimeException("Slot {$slot->label} diblokir karena jadwal maintenance ({$m->reason_type}).");
                    }
                }
            }

            // Check existing active booking_details (locked or confirmed).
            $conflicting = BookingDetail::query()
                ->where('court_id', $court->id)
                ->whereDate('slot_date', $date->toDateString())
                ->whereIn('time_slot_id', $slotIds)
                ->whereIn('slot_status', [BookingDetail::SLOT_LOCKED, BookingDetail::SLOT_CONFIRMED])
                ->whereHas('booking', function ($q) {
                    $q->whereIn('status', [
                        Booking::STATUS_PENDING,
                        Booking::STATUS_CONFIRMED,
                        Booking::STATUS_CHECKED_IN,
                        Booking::STATUS_COMPLETED,
                    ]);
                })
                ->exists();

            if ($conflicting) {
                throw new \RuntimeException('Maaf, salah satu slot waktu yang Anda pilih baru saja dipesan oleh pengguna lain.');
            }

            $pricing = $this->pricingService->calculateMultipleSlots($court, $date, $slots);
            $deadlineMinutes = (int) Setting::getValue('booking_payment_deadline_minutes', 60);

            $bookingCode = $this->generateBookingCode($date);

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $user?->id,
                'gor_id' => $court->gor_id,
                'customer_name' => $data['customer_name'],
                'customer_whatsapp' => $data['customer_whatsapp'],
                'customer_email' => $data['customer_email'],
                'activity_type' => $data['activity_type'],
                'participant_count' => (int) ($data['participant_count'] ?? 2),
                'notes' => $data['notes'] ?? null,
                'booking_date' => $date->toDateString(),
                'start_time' => $slots->first()->start_time,
                'end_time' => $slots->last()->end_time,
                'duration_hours' => $slots->count(),
                'subtotal' => $pricing['subtotal'],
                'discount_amount' => $pricing['discount_amount'],
                'extra_fee_amount' => $pricing['extra_fee_amount'],
                'total_amount' => $pricing['total_amount'],
                'status' => Booking::STATUS_PENDING,
                'payment_deadline' => now()->addMinutes($deadlineMinutes),
            ]);

            foreach ($slots as $slot) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'court_id' => $court->id,
                    'time_slot_id' => $slot->id,
                    'slot_date' => $date->toDateString(),
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'price' => $pricing['breakdown'][$slot->id]['final_price'],
                    'slot_status' => BookingDetail::SLOT_LOCKED,
                ]);
            }

            Payment::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'booking_id' => $booking->id,
                'payment_method' => $data['payment_method'] ?? Payment::METHOD_BANK_TRANSFER,
                'amount' => $pricing['total_amount'],
                'status' => Payment::STATUS_UNPAID,
            ]);

            $this->activityLogService->log(
                'booking.created',
                $booking,
                "Booking {$booking->booking_code} dibuat untuk {$court->name} tanggal {$date->toDateString()}."
            );

            return $booking;
        });

        $this->notificationService->sendBookingNotification(
            $booking,
            'booking_created',
            'Booking Berhasil Dibuat',
            "Reservasi Anda di {$booking->gor->name} pada {$booking->booking_date->format('d M Y')} berhasil dibuat. Segera selesaikan pembayaran sebelum {$booking->payment_deadline->format('d M Y H:i')} WIB."
        );

        return $booking;
    }

    public function cancelBooking(Booking $booking, string $reason, ?User $actor = null): Booking
    {
        DB::transaction(function () use ($booking, $reason, $actor) {
            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            $booking->details()->update(['slot_status' => BookingDetail::SLOT_RELEASED]);

            $this->activityLogService->log(
                'booking.cancelled',
                $booking,
                "Booking {$booking->booking_code} dibatalkan oleh " . ($actor?->name ?? 'Sistem') . ". Alasan: {$reason}"
            );
        });

        $this->notificationService->sendBookingNotification(
            $booking,
            'booking_cancelled',
            'Booking Dibatalkan',
            "Reservasi {$booking->booking_code} telah dibatalkan. Alasan: {$reason}"
        );

        return $booking->fresh();
    }

    public function approveBooking(Booking $booking, User $actor): Booking
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            throw new \RuntimeException('Hanya booking berstatus Pending yang dapat disetujui.');
        }

        DB::transaction(function () use ($booking, $actor) {
            $booking->update([
                'status' => Booking::STATUS_CONFIRMED,
                'approved_at' => now(),
                'approved_by' => $actor->id,
            ]);
            $booking->details()->update(['slot_status' => BookingDetail::SLOT_CONFIRMED]);

            $this->activityLogService->log('booking.approved', $booking, "Booking {$booking->booking_code} disetujui oleh {$actor->name}.");
        });

        $this->notificationService->sendBookingNotification(
            $booking,
            'booking_approved',
            'Booking Disetujui',
            "Reservasi {$booking->booking_code} telah disetujui. Tunjukkan e-tiket kepada petugas saat check-in."
        );

        return $booking->fresh();
    }

    public function rejectBooking(Booking $booking, string $reason, User $actor): Booking
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            throw new \RuntimeException('Hanya booking berstatus Pending yang dapat ditolak.');
        }

        DB::transaction(function () use ($booking, $reason, $actor) {
            $booking->update([
                'status' => Booking::STATUS_REJECTED,
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);
            $booking->details()->update(['slot_status' => BookingDetail::SLOT_RELEASED]);
            $booking->payments()
                ->whereIn('status', [Payment::STATUS_UNPAID, Payment::STATUS_PENDING])
                ->update(['status' => Payment::STATUS_FAILED, 'rejection_reason' => $reason]);

            $this->activityLogService->log('booking.rejected', $booking, "Booking {$booking->booking_code} ditolak oleh {$actor->name}. Alasan: {$reason}");
        });

        $this->notificationService->sendBookingNotification(
            $booking,
            'booking_rejected',
            'Booking Ditolak',
            "Reservasi {$booking->booking_code} ditolak. Alasan: {$reason}"
        );

        return $booking->fresh();
    }

    public function expireUnpaidBookings(): int
    {
        $expiredBookings = Booking::where('status', Booking::STATUS_PENDING)
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<=', now())
            ->get();

        $count = 0;
        foreach ($expiredBookings as $booking) {
            // Do not expire if customer already uploaded manual payment waiting for admin verification.
            $hasPendingManualVerification = $booking->payments()
                ->where('status', Payment::STATUS_PENDING)
                ->exists();

            if ($hasPendingManualVerification) {
                continue;
            }

            DB::transaction(function () use ($booking) {
                $booking->update(['status' => Booking::STATUS_EXPIRED]);
                $booking->details()->update(['slot_status' => BookingDetail::SLOT_RELEASED]);
                $booking->payments()
                    ->where('status', Payment::STATUS_UNPAID)
                    ->update(['status' => Payment::STATUS_EXPIRED]);
            });

            $this->notificationService->sendBookingNotification(
                $booking,
                'booking_expired',
                'Booking Kedaluwarsa',
                "Batas waktu pembayaran untuk booking {$booking->booking_code} telah berakhir sehingga slot dilepas kembali."
            );

            $count++;
        }

        return $count;
    }

    protected function releaseExpiredBookingsForDate(int $courtId, Carbon $date): void
    {
        $staleBookings = Booking::where('status', Booking::STATUS_PENDING)
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<=', now())
            ->whereHas('details', function ($q) use ($courtId, $date) {
                $q->where('court_id', $courtId)->whereDate('slot_date', $date->toDateString());
            })
            ->get();

        foreach ($staleBookings as $booking) {
            $hasPendingVerification = $booking->payments()->where('status', Payment::STATUS_PENDING)->exists();
            if ($hasPendingVerification) {
                continue;
            }
            $booking->update(['status' => Booking::STATUS_EXPIRED]);
            $booking->details()->update(['slot_status' => BookingDetail::SLOT_RELEASED]);
            $booking->payments()->where('status', Payment::STATUS_UNPAID)->update(['status' => Payment::STATUS_EXPIRED]);
        }
    }

    public function generateBookingCode(Carbon $date): string
    {
        $prefix = 'SRG-' . now()->format('Ymd') . '-';
        $latest = Booking::withTrashed()
            ->where('booking_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $seq = 1;
        if ($latest) {
            $parts = explode('-', $latest->booking_code);
            $seq = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    public function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}
