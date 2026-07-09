<?php

namespace App\Services\Planificacion;

use App\Models\Entidad;
use App\Models\Proyecto;
use App\Models\User;

class ProyectoService
{
    public function crear(User $user, array $datos): Proyecto
    {
        $entidad = Entidad::find($user->entidad_id);
        $cup = Proyecto::generarCup($entidad?->id);

        return Proyecto::create([
            ...$datos,
            'user_id' => $user->id,
            'cup' => $cup,
            'estado' => true,
        ]);
    }

    public function actualizar(Proyecto $proyecto, array $datos): Proyecto
    {
        $proyecto->update($datos);

        return $proyecto;
    }

    public function inhabilitar(Proyecto $proyecto): void
    {
        $proyecto->update(['estado' => false]);
        $proyecto->delete();
    }
}
