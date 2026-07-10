<?php

namespace App\Services\Planificacion;

use App\Models\Indicador;

class IndicadorService
{
    public function crear(array $datos): Indicador
    {
        return Indicador::create([
            ...$datos,
            'estado' => true,
        ]);
    }

    public function actualizar(Indicador $indicador, array $datos): Indicador
    {
        $indicador->update($datos);

        return $indicador;
    }
}
