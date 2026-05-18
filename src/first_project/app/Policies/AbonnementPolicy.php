<?php

namespace App\Policies;

use App\Models\Abonnement;
use App\Models\User;

class AbonnementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Abonnement $abonnement): bool
    {
        return $abonnement->user_id === $user->id || $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Abonnement $abonnement): bool
    {
        return $abonnement->user_id === $user->id || $user->role === 'admin';
    }

    public function delete(User $user, Abonnement $abonnement): bool
    {
        return $abonnement->user_id === $user->id || $user->role === 'admin';
    }
}
