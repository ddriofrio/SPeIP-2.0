<?php

namespace App\Services\Planificacion;

use App\Models\Oei;
use App\Models\User;

class OeiService
{
    public function crear(User $user, array $datos): Oei
    {
        return Oei::create([
            ...$datos,
            'user_id' => $user->id,
            'estado' => true,
        ]);
    }

    public function actualizar(Oei $oei, array $datos): Oei
    {
        $oei->update($datos);

        return $oei;
    }
}
