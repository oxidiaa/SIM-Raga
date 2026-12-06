<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $booking->booking_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { border-bottom: 2px solid #112d4e; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #112d4e; margin: 0; }
        .subtitle { font-size: 11px; color: #059669; margin: 2px 0 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; color: #112d4e; }
        .right { text-align: right; }
        .badge { display: inline-block; padding: 4px 8px; background: #e2e8f0; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">INVOICE RESERVASI — SIM-RAGA</p>
        <p class="subtitle">DISPARPORA Kabupaten Karawang | Pemerintah Daerah Kabupaten Karawang</p>
    </div>

    <p><strong>Kode Booking:</strong> {{ $booking->booking_code }}<br>
    <strong>No. Invoice:</strong> {{ $booking->latestPayment?->invoice_number ?? '-' }}<br>
    <strong>Status Pembayaran:</strong> <span class="badge">{{ $booking->latestPayment?->statusLabel() ?? 'Belum Dibayar' }}</span></p>

    <p><strong>Pemesan:</strong> {{ $booking->customer_name }} ({{ $booking->customer_whatsapp }} / {{ $booking->customer_email }})<br>
    <strong>Lokasi GOR:</strong> {{ $booking->gor->name }}<br>
    <strong>Tanggal Main:</strong> {{ $booking->booking_date->format('d M Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Kategori</th>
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
        Dicetak otomatis oleh Sistem Informasi Manajemen dan Reservasi Gelanggang Olahraga (SIM-RAGA) Kabupaten Karawang pada {{ now()->format('d M Y H:i') }} WIB.
    </p>
</body>
</html>
