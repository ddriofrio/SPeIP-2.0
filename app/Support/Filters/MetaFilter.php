<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MetaFilter
{
    public static function aplicar(Builder $query, Request $request): void
    {
        $criterio = $request->input('criterio', 'nombre');

        match ($criterio) {
            'nombre' => self::porNombre($query, $request),
            'proyecto' => self::porProyecto($query, $request),
            'indicador' => self::porIndicador($query, $request),
            default => null,
        };
    }

    private static function porNombre(Builder $query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where('nombre_meta', 'like', "%{$request->valor}%");
        }
    }

    private static function porProyecto(Builder $query, Request $request): void
    {
        if ($request->filled('proyecto_id')) {
            $query->where('proyecto_id', $request->proyecto_id);
        }
    }

    private static function porIndicador(Builder $query, Request $request): void
    {
        if ($request->filled('indicador')) {
            match ($request->indicador) {
                'con' => $query->has('indicador'),
                'sin' => $query->doesntHave('indicador'),
                default => null,
            };
        }
    }
}
