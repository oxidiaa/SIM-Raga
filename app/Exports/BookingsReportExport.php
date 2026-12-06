<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingsReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        protected Collection $bookings
    ) {}

    public function collection(): Collection
    {
        return $this->bookings;
    }

    public function headings(): array
    {
        return [
            'Kode Booking',
            'GOR',
            'Lapangan',
            'Olahraga',
            'Tanggal',
            'Jam',
            'Durasi (Jam)',
            'Pemesan',
            'WhatsApp',
            'Total Biaya (Rp)',
            'Status Booking',
            'Status Pembayaran',
        ];
    }

    public function map($booking): array
    {
        $firstDetail = $booking->details->first();

        return [
            $booking->booking_code,
            $booking->gor->name ?? '-',
            $firstDetail?->court?->name ?? '-',
            $firstDetail?->court?->sportCategory?->name ?? '-',
            $booking->booking_date->format('Y-m-d'),
            substr($booking->start_time, 0, 5) . ' - ' . substr($booking->end_time, 0, 5),
            $booking->duration_hours,
            $booking->customer_name,
            $booking->customer_whatsapp,
            (float) $booking->total_amount,
            $booking->statusLabel(),
            $booking->latestPayment?->statusLabel() ?? 'Belum Ada',
        ];
    }
}
