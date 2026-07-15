<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProyectoFilter
{
    public static function aplicar(Builder $query, Request $request): void
    {
        $criterio = $request->input('criterio', 'nombre');

        match ($criterio) {
            'nombre' => self::porNombre($query, $request),
            'cup' => self::porCup($query, $request),
            'tipo' => self::porTipo($query, $request),
            'estado' => self::porEstado($query, $request),
            default => null,
        };
    }

    private static function porNombre(Builder $query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where('nombre', 'like', "%{$request->valor}%");
        }
    }

    private static function porCup(Builder $query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where('cup', 'like', "%{$request->valor}%");
        }
    }

    private static function porTipo(Builder $query, Request $request): void
    {
        if ($request->filled('tipo_proyecto')) {
            $query->where('tipo_proyecto', $request->tipo_proyecto);
        }
    }

    private static function porEstado(Builder $query, Request $request): void
    {
        if ($request->filled('estado')) {
            match ($request->estado) {
                'activo' => $query->whereNull('deleted_at')->where('estado', true),
                'inactivo' => $query->whereNull('deleted_at')->where('estado', false),
                'inhabilitado' => $query->whereNotNull('deleted_at'),
                default => null,
            };
        }
    }
}
