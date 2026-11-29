<?php

namespace App\Policies;

use App\Models\Proyek;
use App\Models\User;

class ProyekPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['owner', 'staff', 'freelance'], true);
    }

    public function view(User $user, Proyek $proyek): bool
    {
        if ($user->isOwner() || $user->isStaff()) {
            return true;
        }

        return $user->isFreelance() && $proyek->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function update(User $user, Proyek $proyek): bool
    {
        if ($user->isOwner() || $user->isStaff()) {
            return true;
        }

        // Freelancer hanya boleh memperbarui progres tugas yang ditugaskan kepadanya
        return $user->isFreelance() && $proyek->assigned_user_id === $user->id;
    }

    public function delete(User $user, Proyek $proyek): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function assign(User $user): bool
    {
        return $user->isOwner() || $user->isStaff();
    }
}
