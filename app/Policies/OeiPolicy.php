<?php

namespace App\Policies;

use App\Models\Oei;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class OeiPolicy
{
    public function view(User $user, Oei $oei): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $oei->opnd?->plan?->entidad_id, (int) $oei->user_id);
    }

    public function update(User $user, Oei $oei): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $oei->user_id);
    }

    public function delete(User $user, Oei $oei): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $oei->user_id);
    }
}
