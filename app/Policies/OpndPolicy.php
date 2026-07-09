<?php

namespace App\Policies;

use App\Models\Opnd;
use App\Models\User;

class OpndPolicy
{
    public function view(User $user, Opnd $opnd): bool
    {
        return $opnd->user_id === $user->id;
    }

    public function update(User $user, Opnd $opnd): bool
    {
        return $opnd->user_id === $user->id;
    }

    public function delete(User $user, Opnd $opnd): bool
    {
        return $opnd->user_id === $user->id;
    }
}
