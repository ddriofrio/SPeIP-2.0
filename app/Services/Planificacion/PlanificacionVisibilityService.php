<?php

namespace App\Services\Planificacion;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PlanificacionVisibilityService
{
    public function filtrar(
        Builder $query,
        User $user,
        Request $request,
        ?string $relacionEntidad = null,
        ?string $relacionPropietario = null,
        bool $entidadDirecta = false,
    ): Builder {
        if ($user->esSuperAdmin()) {
            if ($request->filled('entidad_id')) {
                return $this->porEntidad($query, (int) $request->input('entidad_id'), $relacionEntidad, $entidadDirecta);
            }

            return $query;
        }

        if ($user->esAdministrador()) {
            if ($user->entidad_id === null) {
                return $query->whereRaw('1 = 0');
            }

            return $this->porEntidad($query, (int) $user->entidad_id, $relacionEntidad, $entidadDirecta);
        }

        if ($user->esRevisorInstitucional() || $user->esAuditorInterno()) {
            if ($user->entidad_id === null) {
                return $query->whereRaw('1 = 0');
            }

            return $this->porEntidad($query, (int) $user->entidad_id, $relacionEntidad, $entidadDirecta);
        }

        if ($relacionPropietario !== null) {
            return $query->whereHas($relacionPropietario, fn (Builder $owner) => $owner->where('user_id', $user->id));
        }

        return $query->where('user_id', $user->id);
    }

    private function porEntidad(Builder $query, int $entidadId, ?string $relacionEntidad, bool $entidadDirecta): Builder
    {
        if ($entidadDirecta) {
            return $query->where('entidad_id', $entidadId);
        }

        if ($relacionEntidad === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas($relacionEntidad, fn (Builder $entity) => $entity->where('entidad_id', $entidadId));
    }
}
