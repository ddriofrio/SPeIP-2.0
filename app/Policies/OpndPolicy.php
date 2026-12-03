<?php

namespace App\Policies;

use App\Models\Opnd;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class OpndPolicy
{
    public function view(User $user, Opnd $opnd): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $opnd->plan?->entidad_id, (int) $opnd->user_id);
    }

    public function update(User $user, Opnd $opnd): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $opnd->user_id);
    }

    public function delete(User $user, Opnd $opnd): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $opnd->user_id);
    }
}
