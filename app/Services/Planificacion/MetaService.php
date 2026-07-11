<?php

namespace App\Services\Planificacion;

use App\Models\Meta;
use App\Models\Proyecto;

class MetaService
{
    public function crear(array $datos): Meta
    {
        $proyecto = Proyecto::findOrFail($datos['proyecto_id']);

        return Meta::create([
            ...$datos,
            'oei_id' => $proyecto->oei_id,
        ]);
    }

    public function actualizar(Meta $meta, array $datos): Meta
    {
        $meta->update($datos);

        return $meta;
    }

    public function actualizarValor(Meta $meta, float $valorActual): Meta
    {
        $meta->update(['valor_actual' => $valorActual]);

        return $meta;
    }
}
