<?php

namespace App\Services\Planificacion;

use App\Models\Meta;

class MetaService
{
    public function crear(array $datos): Meta
    {
        return Meta::create($datos);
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
