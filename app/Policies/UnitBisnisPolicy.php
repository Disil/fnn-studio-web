<?php

namespace App\Policies;

use App\Models\UnitBisnis;
use App\Models\User;

class UnitBisnisPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner');
    }

    public function view(User $user, UnitBisnis $unitBisnis): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, UnitBisnis $unitBisnis): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, UnitBisnis $unitBisnis): bool
    {
        return $this->viewAny($user);
    }
}
