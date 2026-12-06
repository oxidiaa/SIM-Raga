<?php

namespace App\Services;

use App\Mail\BookingNotificationMail;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function notifyUser(?User $user, string $type, string $title, string $message, array $data = []): void
    {
        if (! $user) {
            return;
        }

        Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    public function sendBookingNotification(Booking $booking, string $type, string $title, string $message): void
    {
        $booking->loadMissing(['gor', 'details.court', 'user']);

        if ($booking->user) {
            $this->notifyUser($booking->user, $type, $title, $message, [
                'booking_id' => $booking->id,
                'booking_code' => $booking->booking_code,
            ]);
        }

        if (! empty($booking->customer_email)) {
            try {
                Mail::to($booking->customer_email)->send(new BookingNotificationMail($booking, $title, $message));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email notifikasi booking: ' . $e->getMessage());
            }
        }

        if (! empty($booking->customer_whatsapp)) {
            $waMessage = $this->formatWhatsAppReceipt($booking, $title, $message);
            $this->sendWhatsApp($booking->customer_whatsapp, $waMessage);
        }
    }

    public function formatWhatsAppReceipt(Booking $booking, string $title, string $message): string
    {
        $courtName = $booking->details->first()?->court?->name ?? '-';
        $timeRange = substr($booking->start_time, 0, 5) . ' - ' . substr($booking->end_time, 0, 5) . ' WIB';
        $total = 'Rp ' . number_format((float) $booking->total_amount, 0, ',', '.');

        return "*[SIM-RAGA KAB. KARAWANG]*\n"
            . "*{$title}*\n\n"
            . "{$message}\n\n"
            . "*STRUK PESANAN:*\n"
            . "• Kode Booking: *{$booking->booking_code}*\n"
            . "• Pemesan: {$booking->customer_name}\n"
            . "• Lokasi: {$booking->gor->name}\n"
            . "• Fasilitas: {$courtName}\n"
            . "• Tanggal: {$booking->booking_date->format('d M Y')}\n"
            . "• Jam: {$timeRange} ({$booking->duration_hours} jam)\n"
            . "• Total Biaya: *{$total}*\n"
            . "• Status: {$booking->statusLabel()}\n\n"
            . "Struk & Barcode/QR Pesanan:\n"
            . $booking->receiptUrl();
    }

    public function sendWhatsApp(string $phone, string $text): void
    {
        if (! config('services.whatsapp.enabled')) {
            Log::info("[SIM-RAGA WhatsApp Outbox -> {$phone}]\n{$text}");
            return;
        }

        $endpoint = config('services.whatsapp.endpoint');
        $token = config('services.whatsapp.token');

        if (! $endpoint || ! $token) {
            Log::info("[SIM-RAGA WhatsApp Outbox (unconfigured) -> {$phone}]\n{$text}");
            return;
        }

        try {
            Http::withToken($token)->timeout(5)->post($endpoint, [
                'target' => $phone,
                'message' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim WhatsApp notifikasi: ' . $e->getMessage());
        }
    }
}
