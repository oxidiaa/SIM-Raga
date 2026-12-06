<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class ExpireUnpaidBookings extends Command
{
    protected $signature = 'bookings:expire-unpaid';

    protected $description = 'Melepas slot booking yang melewati batas waktu pembayaran.';

    public function handle(BookingService $bookingService): int
    {
        $count = $bookingService->expireUnpaidBookings();
        $this->info("{$count} booking kedaluwarsa telah diproses.");

        return self::SUCCESS;
    }
}
