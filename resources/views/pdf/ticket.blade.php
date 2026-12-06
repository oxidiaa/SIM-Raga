<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Tiket {{ $booking->booking_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; }
        .card { border: 2px solid #112d4e; padding: 20px; border-radius: 8px; }
        .code { font-size: 22px; font-weight: bold; color: #059669; letter-spacing: 1px; }
    </style>
</head>
<body>
    <div class="card">
        <p style="margin:0; font-size: 11px; color: #64748b;">E-TIKET RESMI PENGGUNAAN GOR — DISPARPORA KAB. KARAWANG</p>
        <p class="code">{{ $booking->booking_code }}</p>
        <hr>
        <p><strong>GOR:</strong> {{ $booking->gor->name }}</p>
        <p><strong>Lapangan:</strong> {{ $booking->details->first()?->court?->name }} ({{ $booking->details->first()?->court?->sportCategory?->name }})</p>
        <p><strong>Tanggal & Jam:</strong> {{ $booking->booking_date->format('d M Y') }} | {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</p>
        <p><strong>Pemesan:</strong> {{ $booking->customer_name }} ({{ $booking->customer_whatsapp }})</p>
        <p><strong>Status:</strong> {{ $booking->statusLabel() }}</p>
        <hr>
        <p style="font-size: 10px; color: #475569;">Harap tunjukkan E-Tiket ini kepada petugas lapangan saat melakukan check-in di lokasi GOR.</p>
    </div>
</body>
</html>
