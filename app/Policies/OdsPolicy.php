<?php

namespace App\Policies;

use App\Models\Ods;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class OdsPolicy
{
    public function view(User $user, Ods $od): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $od->user?->entidad_id, (int) $od->user_id);
    }

    public function update(User $user, Ods $od): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $od->user_id);
    }

    public function delete(User $user, Ods $od): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $od->user_id);
    }
}
