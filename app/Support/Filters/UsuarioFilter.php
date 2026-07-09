<?php

namespace App\Support\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;

/**
 * Aplica los filtros de búsqueda (nombre, cédula, rol, entidad, estado)
 * sobre una consulta de usuarios. Funciona tanto con Eloquent\Builder
 * como con relaciones (p. ej. $entidad->usuarios()), ya que ambas mutan
 * y devuelven su propio query al encadenar where().
 *
 * Reemplaza el switch de filtrado que estaba duplicado en
 * Admin\UsuarioController::index y SuperAdmin\SuperAdminUsuarioController::index.
 */
class UsuarioFilter
{
    /**
     * @param  Builder|Relation  $query
     */
    public static function aplicar($query, Request $request): void
    {
        $criterio = $request->input('criterio', 'nombre');

        match ($criterio) {
            'nombre' => self::porNombre($query, $request),
            'cedula' => self::porCedula($query, $request),
            'rol' => self::porRol($query, $request),
            'entidad' => self::porEntidad($query, $request),
            'estado' => self::porEstado($query, $request),
            default => null,
        };
    }

    private static function porNombre($query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombres', 'like', "%{$request->valor}%")
                    ->orWhere('apellidos', 'like', "%{$request->valor}%");
            });
        }
    }

    private static function porCedula($query, Request $request): void
    {
        if ($request->filled('valor')) {
            $query->where('cedula', 'like', "%{$request->valor}%");
        }
    }

    private static function porRol($query, Request $request): void
    {
        if ($request->filled('rol_id')) {
            $query->where('rol_id', $request->rol_id);
        }
    }

    private static function porEntidad($query, Request $request): void
    {
        if ($request->filled('entidad_id')) {
            $query->where('entidad_id', $request->entidad_id);
        }
    }

    private static function porEstado($query, Request $request): void
    {
        if ($request->filled('estado')) {
            match ($request->estado) {
                'activo' => $query->whereNull('users.deleted_at')->where('users.estado', true),
                'inactivo' => $query->whereNull('users.deleted_at')->where('users.estado', false),
                'inhabilitado' => $query->whereNotNull('users.deleted_at'),
                default => null,
            };
        }
    }
}
