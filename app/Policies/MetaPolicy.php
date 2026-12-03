<?php

namespace App\Policies;

use App\Models\Meta;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class MetaPolicy
{
    public function view(User $user, Meta $meta): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $meta->proyecto?->oei?->opnd?->plan?->entidad_id, (int) $meta->proyecto?->user_id);
    }

    public function update(User $user, Meta $meta): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $meta->proyecto?->user_id);
    }

    public function delete(User $user, Meta $meta): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $meta->proyecto?->user_id);
    }
}
