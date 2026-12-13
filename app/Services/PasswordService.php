<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Centraliza la contraseña temporal.
 */
class PasswordService
{
    public const TEMPORAL = 'Clave123';

    public const SUPERADMIN_TEMPORAL = 'Admin@2025!';

    public function resetear(User $user): string
    {
        $user->update([
            'password' => Hash::make(self::TEMPORAL),
            'must_change_password' => true,
        ]);

        return self::TEMPORAL;
    }
}
