<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner();
    }

    public function view(User $user, User $target): bool
    {
        return $user->isOwner() || $user->id === $target->id;
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, User $target): bool
    {
        if ($user->isOwner()) {
            return true;
        }

        // Staff tidak boleh mengelola akun owner atau sesama staff
        if ($user->isStaff()) {
            return $target->isFreelance();
        }

        return false;
    }

    public function delete(User $user, User $target): bool
    {
        if ($user->id === $target->id) {
            return false;
        }

        if ($user->isOwner()) {
            return true;
        }

        // Staff tidak boleh menghapus akun owner atau sesama staff
        if ($user->isStaff()) {
            return $target->isFreelance();
        }

        return false;
    }
}
