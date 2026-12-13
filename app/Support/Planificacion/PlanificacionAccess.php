<?php

namespace App\Support\Planificacion;

use App\Models\User;

class PlanificacionAccess
{
    public static function puedeVer(User $user, ?int $entidadId, ?int $propietarioId): bool
    {
        if ($user->esSuperAdmin()) {
            return true;
        }

        if ($user->esAdministrador()) {
            return $user->entidad_id !== null && (int) $user->entidad_id === $entidadId;
        }

        if ($user->esRevisorInstitucional() || $user->esAuditorInterno()) {
            return $user->entidad_id !== null && (int) $user->entidad_id === $entidadId;
        }

        return $user->esOperativo() && $propietarioId === $user->id;
    }

    public static function puedeModificar(User $user, ?int $propietarioId): bool
    {
        return $user->esOperativo() && $propietarioId === $user->id;
    }
}
