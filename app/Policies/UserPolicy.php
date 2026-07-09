<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Un administrador solo puede gestionar usuarios de su propia entidad.
     * Reemplaza el método privado autorizar() duplicado en UsuarioController.
     */
    public function gestionar(User $auth, User $user): bool
    {
        return $auth->esAdministrador() && $user->entidad_id === $auth->entidad_id;
    }
}
