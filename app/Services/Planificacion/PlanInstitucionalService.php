<?php

namespace App\Services\Planificacion;

use App\Models\PlanInstitucional;
use App\Models\User;

class PlanInstitucionalService
{
    public function crear(User $user, array $datos): PlanInstitucional
    {
        $entidad = $user->entidades()->first();
        $odsSeleccionados = $datos['ods_seleccionados'] ?? [];
        unset($datos['ods_seleccionados']);

        $plan = PlanInstitucional::create([
            ...$datos,
            'entidad_id' => $entidad->id,
            'user_id' => $user->id,
            'estado' => true,
        ]);

        $plan->ods()->sync($odsSeleccionados);

        return $plan;
    }

    public function actualizar(PlanInstitucional $plan, array $datos): PlanInstitucional
    {
        $odsSeleccionados = $datos['ods_seleccionados'] ?? [];
        unset($datos['ods_seleccionados']);

        $plan->update($datos);
        $plan->ods()->sync($odsSeleccionados);

        return $plan;
    }

    public function inhabilitar(PlanInstitucional $plan): void
    {
        $plan->update(['estado' => false]);

        // Elimina de forma permanente todo lo asociado al plan: OPND, OEI,
        // Proyectos, Metas e Indicadores. Las llaves foráneas de esa cadena
        // están definidas en cascada en la base de datos, así que al
        // eliminar los OPND del plan se limpia automáticamente todo lo que
        // depende de ellos (incluyendo OPND que ya estuvieran inhabilitados
        // individualmente, gracias a withTrashed()).
        $plan->opnds()->withTrashed()->forceDelete();

        $plan->delete();
    }
}
