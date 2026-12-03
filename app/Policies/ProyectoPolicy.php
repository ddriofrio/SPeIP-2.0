<?php

namespace App\Policies;

use App\Models\Proyecto;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class ProyectoPolicy
{
    public function view(User $user, Proyecto $proyecto): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $proyecto->oei?->opnd?->plan?->entidad_id, (int) $proyecto->user_id);
    }

    public function update(User $user, Proyecto $proyecto): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $proyecto->user_id);
    }

    public function delete(User $user, Proyecto $proyecto): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $proyecto->user_id);
    }
}
