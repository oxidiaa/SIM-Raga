<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Tiket {{ $booking->booking_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; }
        .card { border: 2px solid #112d4e; padding: 20px; border-radius: 8px; }
        .logo { display: inline-block; background: #059669; color: #fff; font-weight: bold; padding: 6px 9px; border-radius: 5px; }
        .code { font-size: 22px; font-weight: bold; color: #059669; letter-spacing: 1px; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
    </style>
</head>
<body>
    <div class="card">
        <span class="logo">SIM-RAGA</span>
        <span style="font-size: 11px; color: #64748b;">&nbsp;E-TIKET RESMI PENGGUNAAN GOR — DISPARPORA KAB. KARAWANG</span>
        <table>
            <tr>
                <td>
                    <p class="code">{{ $booking->booking_code }}</p>
                    <p><strong>GOR:</strong> {{ $booking->gor->name }}</p>
                    <p><strong>Lapangan:</strong> {{ $booking->details->first()?->court?->name }} ({{ $booking->details->first()?->court?->sportCategory?->name }})</p>
                    <p><strong>Tanggal & Jam:</strong> {{ $booking->booking_date->format('d M Y') }} | {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</p>
                    <p><strong>Pemesan:</strong> {{ $booking->customer_name }} ({{ $booking->customer_whatsapp }})</p>
                    <p><strong>Status:</strong> {{ $booking->statusLabel() }}</p>
                </td>
                <td style="width: 130px; text-align: center;">
                    <img src="{{ $qr }}" width="120" height="120" alt="QR">
                    <div style="font-size: 9px; color: #64748b;">Scan untuk verifikasi</div>
                </td>
            </tr>
        </table>
        <hr>
        <p style="font-size: 10px; color: #475569;">Tunjukkan e-tiket ini kepada petugas lapangan saat check-in.</p>
    </div>
</body>
</html>
