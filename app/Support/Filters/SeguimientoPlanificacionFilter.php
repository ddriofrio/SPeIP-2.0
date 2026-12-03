<?php

namespace App\Support\Filters;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SeguimientoPlanificacionFilter
{
    public static function aplicar(Builder $query, Request $request, bool $filtrarPorEntidad = false): void
    {
        if ($filtrarPorEntidad && $request->filled('entidad_id')) {
            $entidadId = $request->integer('entidad_id');
            $query->whereHas('proyecto.oei.opnd.plan', fn (Builder $plan) => $plan->where('entidad_id', $entidadId));
        }

        if ($request->filled('valor')) {
            $valor = trim((string) $request->input('valor'));
            $query->where(function (Builder $seguimientos) use ($valor) {
                $seguimientos
                    ->whereHas('proyecto', fn (Builder $proyectos) => $proyectos
                        ->where('nombre', 'like', "%{$valor}%")
                        ->orWhere('cup', 'like', "%{$valor}%"))
                    ->orWhereHas('meta', fn (Builder $metas) => $metas->where('nombre_meta', 'like', "%{$valor}%"))
                    ->orWhereHas('indicador', fn (Builder $indicadores) => $indicadores->where('nombre_indicador', 'like', "%{$valor}%"))
                    ->orWhere('observaciones', 'like', "%{$valor}%");
            });
        }

        if ($request->filled('proyecto_id') && $request->integer('proyecto_id') > 0) {
            $query->where('proyecto_id', $request->integer('proyecto_id'));
        }

        $tipoModulo = TipoModuloSeguimiento::tryFrom((string) $request->input('tipo_modulo'));
        if ($request->filled('tipo_modulo') && $tipoModulo !== null) {
            $query->where('tipo_modulo', $tipoModulo->value);
        }

        $estado = EstadoSeguimiento::tryFrom((string) $request->input('estado_informe'));
        if ($request->filled('estado_informe') && $estado !== null) {
            $query->where('estado_informe', $estado->value);
        }

        if (self::esFechaValida($request->input('fecha_desde'))) {
            $query->whereDate('fecha_seguimiento', '>=', $request->input('fecha_desde'));
        }

        if (self::esFechaValida($request->input('fecha_hasta'))) {
            $query->whereDate('fecha_seguimiento', '<=', $request->input('fecha_hasta'));
        }
    }

    private static function esFechaValida(mixed $fecha): bool
    {
        return is_string($fecha) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) === 1;
    }
}
