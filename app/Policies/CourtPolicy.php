<?php

namespace App\Policies;

use App\Models\Court;
use App\Models\User;

class CourtPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdminGor() || $user->isPetugas();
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
        return $user->isSuperAdmin() || $user->isAdminGor();
    }

    public function update(User $user, Court $court): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdminGor() && in_array($court->gor_id, $user->assignedGorIds(), true);
    }

    public function delete(User $user, Court $court): bool
    {
        return $user->isSuperAdmin() || ($user->isAdminGor() && in_array($court->gor_id, $user->assignedGorIds(), true));
    }
}
