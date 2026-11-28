<?php

namespace App\Policies;

use App\Models\Paket;
use App\Models\User;

class PaketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner');
    }

    public function view(User $user, Paket $paket): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Paket $paket): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Paket $paket): bool
    {
        return $this->viewAny($user);
    }
}
