<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Centraliza la contraseña temporal que antes estaba duplicada como
 * constante PASSWORD_TEMPORAL en 3 controllers distintos.
 */
class PasswordService
{
    public const TEMPORAL = 'Clave123';

    public function resetear(User $user): string
    {
        $user->update([
            'password' => Hash::make(self::TEMPORAL),
            'must_change_password' => true,
        ]);

        return self::TEMPORAL;
    }
}
