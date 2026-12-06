<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return in_array($booking->gor_id, $user->assignedGorIds(), true);
        }

        return $booking->user_id !== null && $booking->user_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return in_array($booking->gor_id, $user->assignedGorIds(), true);
        }

        return $booking->user_id !== null
            && $booking->user_id === $user->id
            && in_array($booking->status, [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED], true);
    }

    public function approve(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin() && in_array($booking->gor_id, $user->assignedGorIds(), true);
    }

    public function checkIn(User $user, Booking $booking): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin() && in_array($booking->gor_id, $user->assignedGorIds(), true);
    }
}
