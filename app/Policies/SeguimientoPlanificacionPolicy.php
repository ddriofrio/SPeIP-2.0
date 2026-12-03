<?php

namespace App\Policies;

use App\Models\SeguimientoPlanificacion;
use App\Models\User;

class SeguimientoPlanificacionPolicy
{
    public function view(User $user, SeguimientoPlanificacion $seguimiento): bool
    {
        return $user->esOperativo() && $seguimiento->user_id === $user->id;
    }
}
