<?php

namespace App\Policies;

use App\Models\Court;
use App\Models\User;

class CourtPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, Court $court): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return in_array($court->gor_id, $user->assignedGorIds(), true);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function update(User $user, Court $court): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdmin() && in_array($court->gor_id, $user->assignedGorIds(), true);
    }

    public function delete(User $user, Court $court): bool
    {
        return $user->isSuperAdmin() || ($user->isAdmin() && in_array($court->gor_id, $user->assignedGorIds(), true));
    }
}
