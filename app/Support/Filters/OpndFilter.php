<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OpndFilter
{
    public static function aplicar(Builder $query, Request $request): void
    {
        $criterio = $request->input('criterio', 'nombre');

        match ($criterio) {
            'nombre' => self::porNombre($query, $request),
            'eje' => self::porEje($query, $request),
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

    private static function porEje(Builder $query, Request $request): void
    {
        if ($request->filled('eje')) {
            $query->where('eje', $request->eje);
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
