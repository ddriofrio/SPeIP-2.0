<?php

namespace App\Policies;

use App\Models\Oei;
use App\Models\User;

class OeiPolicy
{
    public function view(User $user, Oei $oei): bool
    {
        return $oei->user_id === $user->id;
    }

    public function update(User $user, Oei $oei): bool
    {
        return $oei->user_id === $user->id;
    }

    public function delete(User $user, Oei $oei): bool
    {
        return $oei->user_id === $user->id;
    }
}
