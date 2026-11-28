<?php

namespace App\Policies;

use App\Models\Klien;
use App\Models\User;

class KlienPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner') || $user->hasRole('staff');
    }

    public function view(User $user, Klien $klien): bool
    {
        return $user->hasRole('owner') || $user->hasRole('staff');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('owner')
            || ($user->hasRole('staff') && $user->unit_id !== null);
    }

    public function update(User $user, Klien $klien): bool
    {
        return $this->view($user, $klien)
            && ($user->hasRole('owner') || $user->hasRole('staff'));
    }

    public function delete(User $user, Klien $klien): bool
    {
        return $this->update($user, $klien);
    }
}
