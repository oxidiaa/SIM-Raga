<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <h2 style="color: #112d4e;">SIM-RAGA — DISPARPORA Kabupaten Karawang</h2>
    <h3>{{ $subjectTitle }}</h3>
    <p>Halo <strong>{{ $booking->customer_name }}</strong>,</p>
    <p>{{ $bodyMessage }}</p>
    <p>
        <strong>Kode Booking:</strong> {{ $booking->booking_code }}<br>
        <strong>GOR:</strong> {{ $booking->gor->name }}<br>
        <strong>Tanggal:</strong> {{ $booking->booking_date->format('d M Y') }}<br>
        <strong>Jam:</strong> {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB
    </p>
    <p>Terima kasih telah menggunakan layanan resmi DISPARPORA Kabupaten Karawang.</p>
</body>
</html>
