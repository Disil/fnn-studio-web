<?php

namespace App\Policies;

use App\Models\JenisLayanan;
use App\Models\User;

class JenisLayananPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner');
    }

    public function view(User $user, JenisLayanan $jenisLayanan): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, JenisLayanan $jenisLayanan): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, JenisLayanan $jenisLayanan): bool
    {
        return $this->viewAny($user);
    }
}
