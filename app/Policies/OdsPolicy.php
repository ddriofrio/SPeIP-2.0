<?php

namespace App\Policies;

use App\Models\Ods;
use App\Models\User;

class OdsPolicy
{
    public function view(User $user, Ods $od): bool
    {
        return $od->user_id === $user->id;
    }

    public function update(User $user, Ods $od): bool
    {
        return $od->user_id === $user->id;
    }

    public function delete(User $user, Ods $od): bool
    {
        return $od->user_id === $user->id;
    }
}
