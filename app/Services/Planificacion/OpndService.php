<?php

namespace App\Services\Planificacion;

use App\Models\Opnd;
use App\Models\User;

class OpndService
{
    public function crear(User $user, array $datos): Opnd
    {
        return Opnd::create([
            ...$datos,
            'user_id' => $user->id,
            'estado' => true,
        ]);
    }

    public function actualizar(Opnd $opnd, array $datos): Opnd
    {
        $opnd->update($datos);

        return $opnd;
    }
}
