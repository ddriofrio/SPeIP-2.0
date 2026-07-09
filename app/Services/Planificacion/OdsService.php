<?php

namespace App\Services\Planificacion;

use App\Models\Ods;
use App\Models\User;

class OdsService
{
    public function crear(User $user, array $datos): Ods
    {
        return Ods::create([
            ...$datos,
            'nombre' => $this->nombreDelCatalogo($datos['numero']),
            'user_id' => $user->id,
            'estado' => true,
        ]);
    }

    public function actualizar(Ods $od, array $datos): Ods
    {
        $od->update([
            ...$datos,
            'nombre' => $this->nombreDelCatalogo($datos['numero']),
        ]);

        return $od;
    }

    private function nombreDelCatalogo(int $numero): string
    {
        return Ods::catalogo()[$numero] ?? '';
    }
}
