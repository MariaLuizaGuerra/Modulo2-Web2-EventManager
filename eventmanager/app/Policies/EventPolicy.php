<?php

namespace App\Policies;

use App\Models\User;

class EventPolicy
{
    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user): bool
    {
        return $user->is_admin;
    }

    public function restore(User $user): bool
    {
        return $user->is_admin;
    }
}
