<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi SIM-RAGA</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px; text-align: left; }
        th { background: #112d4e; color: #ffffff; }
    </style>
</head>
<body>
    <h2 style="margin:0; color:#112d4e;">LAPORAN RESERVASI & PENDAPATAN SIM-RAGA</h2>
    <p style="margin:2px 0 10px;">DISPARPORA Kabupaten Karawang | Periode: {{ $startDate ?? 'Semua' }} s/d {{ $endDate ?? 'Semua' }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>GOR</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Pemesan</th>
                <th>Total (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
                <tr>
                    <td>{{ $b->booking_code }}</td>
                    <td>{{ $b->gor->name ?? '-' }}</td>
                    <td>{{ $b->details->first()?->court?->name ?? '-' }}</td>
                    <td>{{ $b->booking_date->format('d/m/Y') }}</td>
                    <td>{{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }}</td>
                    <td>{{ $b->customer_name }}</td>
                    <td>{{ number_format($b->total_amount, 0, ',', '.') }}</td>
                    <td>{{ $b->statusLabel() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
