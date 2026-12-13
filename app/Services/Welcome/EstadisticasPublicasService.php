<?php

namespace App\Services\Welcome;

use App\Models\Entidad;
use App\Models\Meta;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\User;

class EstadisticasPublicasService
{
    /** @return array<string, int> */
    public function paraPortada(): array
    {
        return [
            'instituciones_activas' => Entidad::query()
                ->where('estado', true)
                ->count(),
            'usuarios_activos' => User::query()
                ->where('estado', true)
                ->count(),
            'proyectos_registrados' => Proyecto::withoutTrashed()
                ->where('estado', true)
                ->count(),
            'metas_registradas' => Meta::query()
                ->count(),
            'planes_activos' => PlanInstitucional::query()
                ->where('estado', true)
                ->count(),
        ];
    }
}
