<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentService
{
    public function __construct(
        protected ActivityLogService $activityLogService,
        protected NotificationService $notificationService
    ) {}

    public function submitManualProof(Payment $payment, string $method, ?UploadedFile $proofFile = null): Payment
    {
        $path = $payment->proof_file;
        if ($proofFile) {
            $path = $proofFile->store('payment-proofs', 'public');
        }

        $payment->update([
            'payment_method' => $method,
            'proof_file' => $path,
            'status' => Payment::STATUS_PENDING,
            'rejection_reason' => null,
        ]);

        $this->activityLogService->log(
            'payment.submitted',
            $payment,
            "Bukti pembayaran {$payment->invoice_number} diunggah ({$method})."
        );

        $this->notificationService->sendBookingNotification(
            $payment->booking,
            'payment_pending',
            'Pembayaran Menunggu Verifikasi',
            "Bukti pembayaran untuk {$payment->booking->booking_code} telah diterima dan sedang diverifikasi oleh petugas/admin GOR."
        );

        return $payment->fresh();
    }

    public function verifyPayment(Payment $payment, User $verifier): Payment
    {
        DB::transaction(function () use ($payment, $verifier) {
            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => $payment->paid_at ?? now(),
                'verified_by' => $verifier->id,
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            $booking = $payment->booking;
            if ($booking && $booking->status === Booking::STATUS_PENDING) {
                $booking->update(['status' => Booking::STATUS_CONFIRMED]);
                $booking->details()->update(['slot_status' => BookingDetail::SLOT_CONFIRMED]);
            }

            $this->activityLogService->log(
                'payment.verified',
                $payment,
                "Pembayaran {$payment->invoice_number} diverifikasi oleh {$verifier->name}."
            );
        });

        $this->notificationService->sendBookingNotification(
            $payment->booking->fresh(),
            'payment_verified',
            'Pembayaran Dikonfirmasi',
            "Pembayaran untuk booking {$payment->booking->booking_code} telah lunas dan reservasi Anda dikonfirmasi."
        );

        return $payment->fresh();
    }

    public function rejectPayment(Payment $payment, User $verifier, string $reason): Payment
    {
        $payment->update([
            'status' => Payment::STATUS_FAILED,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);

        $this->activityLogService->log(
            'payment.rejected',
            $payment,
            "Pembayaran {$payment->invoice_number} ditolak oleh {$verifier->name}. Alasan: {$reason}"
        );

        $this->notificationService->sendBookingNotification(
            $payment->booking,
            'payment_rejected',
            'Pembayaran Ditolak',
            "Pembayaran untuk booking {$payment->booking->booking_code} ditolak. Alasan: {$reason}. Silakan unggah ulang bukti yang valid."
        );

        return $payment->fresh();
    }

    public function createMidtransSnapToken(Payment $payment): ?string
    {
        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            return null;
        }

        $isProd = (bool) config('services.midtrans.is_production', false);
        $url = $isProd
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $orderId = $payment->invoice_number . '-' . time();
        $booking = $payment->booking;

        $response = Http::withBasicAuth($serverKey, '')
            ->post($url, [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) round($payment->amount),
                ],
                'customer_details' => [
                    'first_name' => $booking->customer_name,
                    'email' => $booking->customer_email,
                    'phone' => $booking->customer_whatsapp,
                ],
            ]);

        if ($response->successful()) {
            $token = $response->json('token');
            $payment->update([
                'payment_method' => Payment::METHOD_MIDTRANS,
                'midtrans_order_id' => $orderId,
                'midtrans_snap_token' => $token,
                'status' => Payment::STATUS_PENDING,
            ]);

            return $token;
        }

        return null;
    }

    public function handleMidtransWebhook(array $payload): bool
    {
        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            return false;
        }

        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return false;
        }

        $payment = Payment::where('midtrans_order_id', $orderId)->first();
        if (! $payment) {
            return false;
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? 'accept';

        if (($transactionStatus === 'capture' && $fraudStatus === 'accept') || $transactionStatus === 'settlement') {
            DB::transaction(function () use ($payment, $payload) {
                $payment->update([
                    'status' => Payment::STATUS_PAID,
                    'payment_channel' => $payload['payment_type'] ?? 'midtrans',
                    'gateway_payload' => $payload,
                    'paid_at' => now(),
                ]);

                $booking = $payment->booking;
                if ($booking && $booking->status === Booking::STATUS_PENDING) {
                    $booking->update(['status' => Booking::STATUS_CONFIRMED]);
                    $booking->details()->update(['slot_status' => BookingDetail::SLOT_CONFIRMED]);
                }
            });
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
            $payment->update([
                'status' => $transactionStatus === 'expire' ? Payment::STATUS_EXPIRED : Payment::STATUS_FAILED,
                'gateway_payload' => $payload,
            ]);
        }

        return true;
    }
}
