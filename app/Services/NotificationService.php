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

        if (config('services.whatsapp.enabled') && ! empty($booking->customer_whatsapp)) {
            $this->sendWhatsApp($booking->customer_whatsapp, "{$title}\n\n{$message}\nKode Booking: {$booking->booking_code}");
        }
    }

    public function sendWhatsApp(string $phone, string $text): void
    {
        $endpoint = config('services.whatsapp.endpoint');
        $token = config('services.whatsapp.token');

        if (! $endpoint || ! $token) {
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
