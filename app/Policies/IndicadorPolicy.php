<?php

namespace App\Policies;

use App\Models\Indicador;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class IndicadorPolicy
{
    public function view(User $user, Indicador $indicador): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $indicador->meta?->proyecto?->oei?->opnd?->plan?->entidad_id, (int) $indicador->meta?->proyecto?->user_id);
    }

    public function update(User $user, Indicador $indicador): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $indicador->meta?->proyecto?->user_id);
    }

    public function delete(User $user, Indicador $indicador): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $indicador->meta?->proyecto?->user_id);
    }
}
