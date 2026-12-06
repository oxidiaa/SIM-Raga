<?php

namespace App\Policies;

use App\Models\Gor;
use App\Models\User;

class GorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdminGor();
    }

    public function view(User $user, Gor $gor): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return in_array($gor->id, $user->assignedGorIds(), true);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Gor $gor): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdminGor() && in_array($gor->id, $user->assignedGorIds(), true);
    }

    public function delete(User $user, Gor $gor): bool
    {
        return $user->isSuperAdmin();
    }
}
