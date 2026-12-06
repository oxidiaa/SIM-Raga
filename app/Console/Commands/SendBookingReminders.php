<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders {--hours=3 : Kirim pengingat untuk booking yang dimulai dalam N jam}';

    protected $description = 'Mengirim pengingat jadwal booking yang mendekati waktu penggunaan.';

    public function handle(NotificationService $notificationService): int
    {
        $hours = (int) $this->option('hours');
        $now = now();
        $limit = now()->addHours($hours);

        $bookings = Booking::with(['user', 'gor'])
            ->where('status', Booking::STATUS_CONFIRMED)
            ->whereNull('reminder_sent_at')
            ->whereBetween('booking_date', [$now->toDateString(), $limit->toDateString()])
            ->get();

        $sent = 0;
        foreach ($bookings as $booking) {
            $start = Carbon::parse($booking->booking_date->toDateString() . ' ' . $booking->start_time);
            if ($start->lt($now) || $start->gt($limit)) {
                continue;
            }

            $notificationService->sendBookingNotification(
                $booking,
                'booking_reminder',
                'Pengingat Jadwal Booking',
                "Jadwal Anda di {$booking->gor->name} dimulai pukul " . substr($booking->start_time, 0, 5) . ' WIB hari ini. Jangan lupa membawa e-tiket.'
            );
            $booking->update(['reminder_sent_at' => now()]);
            $sent++;
        }

        $this->info("{$sent} pengingat booking terkirim.");

        return self::SUCCESS;
    }
}
