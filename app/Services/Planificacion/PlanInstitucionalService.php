<?php

namespace App\Services\Planificacion;

use App\Models\PlanInstitucional;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PlanInstitucionalService
{
    public function crear(User $user, array $datos): PlanInstitucional
    {
        $entidad = $user->entidad()
            ->where('estado', true)
            ->firstOrFail();
        $odsSeleccionados = $datos['ods_seleccionados'] ?? [];
        unset($datos['ods_seleccionados']);

        return DB::transaction(function () use ($datos, $entidad, $user, $odsSeleccionados) {
            $plan = PlanInstitucional::create([
                ...$datos,
                'entidad_id' => $entidad->id,
                'user_id' => $user->id,
                'estado' => true,
            ]);

            $plan->ods()->sync($odsSeleccionados);

            return $plan;
        });
    }

    public function actualizar(PlanInstitucional $plan, array $datos): PlanInstitucional
    {
        $odsSeleccionados = $datos['ods_seleccionados'] ?? [];
        unset($datos['ods_seleccionados']);

        DB::transaction(function () use ($plan, $datos, $odsSeleccionados) {
            $plan->update($datos);
            $plan->ods()->sync($odsSeleccionados);
        });

        return $plan;
    }

    public function inhabilitar(PlanInstitucional $plan): void
    {
        DB::transaction(function () use ($plan) {
            $plan->update(['estado' => false]);

            // Este borrado físico activa las llaves foráneas en cascada y
            // elimina OPND, OEI, proyectos, metas e indicadores del plan.
            $plan->opnds()->withTrashed()->forceDelete();

            $plan->delete();
        });
    }
}
