<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    public function dataUri(string $text, int $size = 180): string
    {
        $result = (new Builder(
            writer: new PngWriter(),
            data: $text,
            size: $size,
            margin: 6,
        ))->build();

        return $result->getDataUri();
    }

    public function forBooking(string $bookingCode): string
    {
        return $this->dataUri(route('booking.verify', $bookingCode));
    }
}
