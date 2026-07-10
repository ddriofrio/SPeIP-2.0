<?php

namespace App\Policies;

use App\Models\Indicador;
use App\Models\User;

class IndicadorPolicy
{
    public function view(User $user, Indicador $indicador): bool
    {
        return $indicador->meta->oei->user_id === $user->id;
    }

    public function update(User $user, Indicador $indicador): bool
    {
        return $indicador->meta->oei->user_id === $user->id;
    }

    public function delete(User $user, Indicador $indicador): bool
    {
        return $indicador->meta->oei->user_id === $user->id;
    }
}
