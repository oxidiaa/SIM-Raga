<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $booking->booking_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { border-bottom: 2px solid #112d4e; padding-bottom: 12px; margin-bottom: 18px; }
        .logo { display: inline-block; background: #059669; color: #fff; font-weight: bold; font-size: 16px; padding: 8px 10px; border-radius: 6px; margin-right: 10px; }
        .title { font-size: 18px; font-weight: bold; color: #112d4e; margin: 0; }
        .subtitle { font-size: 11px; color: #059669; margin: 2px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; color: #112d4e; }
        .right { text-align: right; }
        .badge { display: inline-block; padding: 4px 8px; background: #e2e8f0; font-weight: bold; font-size: 11px; }
        .meta td { border: none; padding: 3px 0; }
    </style>
</head>
<body>
    <div class="header">
        <table class="meta" style="margin:0;">
            <tr>
                <td style="width:60%;">
                    <span class="logo">SIM-RAGA</span>
                    <p class="title" style="display:inline-block;">INVOICE RESERVASI</p>
                    <p class="subtitle">Sistem Informasi Manajemen Reservasi Gelanggang Olahraga — DISPARPORA Kabupaten Karawang</p>
                </td>
                <td class="right"><img src="{{ $qr }}" width="95" height="95" alt="QR Verifikasi"><br><span style="font-size:9px;color:#64748b;">Scan untuk verifikasi reservasi</span></td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr><td style="width:28%;"><strong>Nomor Booking</strong></td><td>: {{ $booking->booking_code }}</td></tr>
        <tr><td><strong>No. Invoice</strong></td><td>: {{ $booking->latestPayment?->invoice_number ?? '-' }}</td></tr>
        <tr><td><strong>Status Pembayaran</strong></td><td>: <span class="badge">{{ $booking->latestPayment?->statusLabel() ?? 'Belum Dibayar' }}</span></td></tr>
        <tr><td><strong>Status Booking</strong></td><td>: {{ $booking->statusLabel() }}</td></tr>
        <tr><td><strong>Nama Pemesan</strong></td><td>: {{ $booking->customer_name }} ({{ $booking->customer_whatsapp }} / {{ $booking->customer_email }})</td></tr>
        <tr><td><strong>Nama GOR</strong></td><td>: {{ $booking->gor->name }}</td></tr>
        <tr><td><strong>Tanggal Penggunaan</strong></td><td>: {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Jenis Lapangan</th>
                <th>Slot Waktu</th>
                <th class="right">Tarif (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booking->details as $detail)
                <tr>
                    <td>{{ $detail->court->name }}</td>
                    <td>{{ $detail->court->sportCategory->name }}</td>
                    <td>{{ substr($detail->start_time, 0, 5) }} - {{ substr($detail->end_time, 0, 5) }} WIB</td>
                    <td class="right">{{ number_format($detail->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3" class="right">TOTAL PEMBAYARAN</th>
                <th class="right">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 24px; font-size: 10px; color: #64748b;">
        Dicetak otomatis oleh SIM-RAGA Kabupaten Karawang pada {{ now()->format('d M Y H:i') }} WIB.
    </p>
</body>
</html>
