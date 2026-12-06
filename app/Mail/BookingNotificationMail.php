<?php

namespace App\Mail;

use App\Models\Booking;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $qrDataUri;
    public string $receiptUrl;

    public function __construct(
        public Booking $booking,
        public string $subjectTitle,
        public string $bodyMessage,
        public bool $attachReceiptPdf = true
    ) {
        $this->booking->loadMissing(['gor', 'details.court.sportCategory', 'latestPayment']);
        $this->qrDataUri = app(QrCodeService::class)->forBooking($this->booking->booking_code);
        $this->receiptUrl = $this->booking->receiptUrl();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[SIM-RAGA Karawang] {$this->subjectTitle} ({$this->booking->booking_code})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-notification',
        );
    }

    public function attachments(): array
    {
        if (! $this->attachReceiptPdf) {
            return [];
        }

        $pdfOutput = Pdf::loadView('pdf.invoice', [
            'booking' => $this->booking,
            'qr' => $this->qrDataUri,
        ])->output();

        return [
            Attachment::fromData(fn () => $pdfOutput, "Struk-{$this->booking->booking_code}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
