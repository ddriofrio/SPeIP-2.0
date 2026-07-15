<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class IndicadorFilter
{
    public static function aplicar(Builder $query, Request $request): void
    {
        $criterio = $request->input('criterio', 'nombre');

        match ($criterio) {
            'nombre' => self::porNombre($query, $request),
            'tipo' => self::porTipo($query, $request),
            'estado' => self::porEstado($query, $request),
            default => null,
        };
    }

    private static function porNombre(Builder $query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where('nombre_indicador', 'like', "%{$request->valor}%");
        }
    }

    private static function porTipo(Builder $query, Request $request): void
    {
        if ($request->filled('tipo_indicador')) {
            $query->where('tipo_indicador', $request->tipo_indicador);
        }
    }

    private static function porEstado(Builder $query, Request $request): void
    {
        if ($request->filled('estado')) {
            match ($request->estado) {
                'activo' => $query->where('estado', true),
                'inactivo' => $query->where('estado', false),
                default => null,
            };
        }
    }
}
