<?php

namespace App\Services\Planificacion;

use App\Models\PlanInstitucional;
use App\Models\User;

class PlanInstitucionalService
{
    public function crear(User $user, array $datos): PlanInstitucional
    {
        $entidad = $user->entidades()->first();

        return PlanInstitucional::create([
            ...$datos,
            'entidad_id' => $entidad->id,
            'user_id' => $user->id,
            'estado' => true,
        ]);
    }

    public function actualizar(PlanInstitucional $plan, array $datos): PlanInstitucional
    {
        $plan->update($datos);

        return $plan;
    }

    public function inhabilitar(PlanInstitucional $plan): void
    {
        $plan->update(['estado' => false]);
        $plan->delete();
    }
}
