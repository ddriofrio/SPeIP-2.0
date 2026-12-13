<?php

namespace App\Policies;

use App\Models\SeguimientoPlanificacion;
use App\Models\User;

class SeguimientoPlanificacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->esSuperAdmin()
            || $user->esAdministrador()
            || $user->esAuditorInterno()
            || $user->esRevisorInstitucional()
            || $user->esOperativo();
    }

    public function create(User $user): bool
    {
        return $user->esRevisorInstitucional();
    }

    public function view(User $user, SeguimientoPlanificacion $seguimiento): bool
    {
        return $this->viewAny($user) && $this->esDeSuEntidad($user, $seguimiento);
    }

    public function update(User $user, SeguimientoPlanificacion $seguimiento): bool
    {
        return $user->esRevisorInstitucional() && $this->esDeSuEntidad($user, $seguimiento);
    }

    public function delete(User $user, SeguimientoPlanificacion $seguimiento): bool
    {
        return $this->update($user, $seguimiento);
    }

    private function esDeSuEntidad(User $user, SeguimientoPlanificacion $seguimiento): bool
    {
        if ($user->esSuperAdmin()) {
            return true;
        }

        if ($user->esOperativo()) {
            return (int) $seguimiento->proyecto?->user_id === (int) $user->id;
        }

        return $user->entidad_id !== null
            && (int) $seguimiento->proyecto?->oei?->opnd?->plan?->entidad_id === (int) $user->entidad_id;
    }
}
