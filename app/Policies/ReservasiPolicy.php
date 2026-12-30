<?php

namespace App\Policies;

use App\Models\Reservasi;
use App\Models\User;

class ReservasiPolicy
{
    public function view(User $user, Reservasi $reservasi): bool
    {
        return $user->role === 'admin' || $reservasi->user_id === $user->id;
    }

    public function cancel(User $user, Reservasi $reservasi): bool
    {
        return $reservasi->user_id === $user->id && $reservasi->status === 'menunggu';
    }
}