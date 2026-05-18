<?php

namespace App\Policies;

use App\Models\Streaming;
use App\Models\User;

class StreamingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Streaming $streaming): bool
    {
        return $streaming->user_id === $user->id || $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Streaming $streaming): bool
    {
        return $streaming->user_id === $user->id || $user->role === 'admin';
    }

    public function delete(User $user, Streaming $streaming): bool
    {
        return $streaming->user_id === $user->id || $user->role === 'admin';
    }
}
