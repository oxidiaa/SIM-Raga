<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1e293b; background: #f8fafc; padding: 24px; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
        <div style="background: #0b1f33; color: #ffffff; padding: 20px 24px;">
            <span style="display: inline-block; background: #059669; color: #fff; font-weight: bold; font-size: 12px; padding: 4px 10px; border-radius: 6px;">SIM-RAGA</span>
            <h2 style="margin: 8px 0 0; font-size: 18px;">{{ $subjectTitle }}</h2>
            <p style="margin: 2px 0 0; font-size: 12px; color: #94a3b8;">DISPARPORA Kabupaten Karawang</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0;">Halo <strong>{{ $booking->customer_name }}</strong>,</p>
            <p>{{ $bodyMessage }}</p>

            <div style="background: #f8fafc; border: 1px dashed #94a3b8; border-radius: 10px; padding: 16px; margin: 18px 0;">
                <p style="margin: 0 0 8px; font-size: 11px; text-transform: uppercase; color: #059669; font-weight: bold;">Struk Pesanan Resmi</p>
                <p style="margin: 0 0 10px; font-size: 20px; font-weight: bold; color: #112d4e; letter-spacing: 1px;">{{ $booking->booking_code }}</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>GOR:</strong> {{ $booking->gor->name }}</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>Fasilitas:</strong> {{ $booking->details->first()?->court?->name ?? '-' }}</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>Tanggal:</strong> {{ $booking->booking_date->format('d M Y') }}</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>Jam:</strong> {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} jam)</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>Total Biaya:</strong> Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                <p style="margin: 4px 0; font-size: 13px;"><strong>Status:</strong> {{ $booking->statusLabel() }}</p>

                <div style="text-align: center; margin-top: 16px;">
                    <img src="{{ $qrDataUri }}" width="140" height="140" alt="QR Code {{ $booking->booking_code }}" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                    <p style="margin: 4px 0 0; font-size: 11px; color: #64748b;">Tunjukkan Barcode / QR Code ini saat tiba di lokasi GOR</p>
                </div>
            </div>

            <p style="text-align: center; margin: 20px 0;">
                <a href="{{ $receiptUrl }}" style="display: inline-block; background: #059669; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 13px; padding: 12px 24px; border-radius: 8px;">
                    Lihat Struk & Barcode Pesanan
                </a>
            </p>

            <p style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                Struk dalam format PDF juga telah dilampirkan pada email ini. Terima kasih telah menggunakan layanan resmi SIM-RAGA DISPARPORA Kabupaten Karawang.
            </p>
        </div>
    </div>
</body>
</html>
