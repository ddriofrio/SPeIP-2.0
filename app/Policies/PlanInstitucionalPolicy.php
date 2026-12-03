<?php

namespace App\Policies;

use App\Models\PlanInstitucional;
use App\Models\User;
use App\Support\Planificacion\PlanificacionAccess;

class PlanInstitucionalPolicy
{
    public function view(User $user, PlanInstitucional $plan): bool
    {
        return PlanificacionAccess::puedeVer($user, (int) $plan->entidad_id, (int) $plan->user_id);
    }

    public function update(User $user, PlanInstitucional $plan): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $plan->user_id);
    }

    public function delete(User $user, PlanInstitucional $plan): bool
    {
        return PlanificacionAccess::puedeModificar($user, (int) $plan->user_id);
    }
}
