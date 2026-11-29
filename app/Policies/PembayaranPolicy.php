<?php

namespace App\Policies;

use App\Models\Pembayaran;
use App\Models\User;

class PembayaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function view(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function verify(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isOwner() || $user->isStaff();
    }

    public function delete(User $user, Pembayaran $pembayaran): bool
    {
        return $user->isOwner() || $user->isStaff();
    }
}
