<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function view(User $user, Payment $payment): bool
    {
        $booking = $payment->booking;
        if (! $booking) {
            return $user->isSuperAdmin();
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return in_array($booking->gor_id, $user->assignedGorIds(), true);
        }

        return $booking->user_id !== null && $booking->user_id === $user->id;
    }

    public function verify(User $user, Payment $payment): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin()
            && in_array($payment->booking?->gor_id, $user->assignedGorIds(), true);
    }
}
