<?php

namespace App\Services\Planificacion;

use App\Enums\TipoModuloSeguimiento;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SeguimientoPlanificacionService
{
    public function registrar(User $usuario, array $datos): SeguimientoPlanificacion
    {
        return DB::transaction(function () use ($usuario, $datos) {
            $proyecto = Proyecto::query()
                ->where('user_id', $usuario->id)
                ->findOrFail($datos['proyecto_id']);

            $tipoModulo = TipoModuloSeguimiento::from($datos['tipo_modulo']);
            $meta = null;
            $indicador = null;

            if (in_array($tipoModulo, [TipoModuloSeguimiento::Meta, TipoModuloSeguimiento::Indicador], true)) {
                $meta = Meta::query()
                    ->where('proyecto_id', $proyecto->id)
                    ->findOrFail($datos['meta_id']);
            }

            if ($tipoModulo === TipoModuloSeguimiento::Indicador) {
                $indicador = Indicador::query()
                    ->where('meta_id', $meta->id)
                    ->findOrFail($datos['indicador_id']);
            }

            return SeguimientoPlanificacion::create([
                'tipo_modulo' => $tipoModulo,
                'proyecto_id' => $proyecto->id,
                'meta_id' => $meta?->id,
                'indicador_id' => $indicador?->id,
                'user_id' => $usuario->id,
                'avance_fisico' => $datos['avance_fisico'],
                'fecha_seguimiento' => $datos['fecha_seguimiento'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });
    }
}
