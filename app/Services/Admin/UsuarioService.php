<?php

namespace App\Services\Admin;

use App\Models\Entidad;
use App\Models\User;
use App\Services\PasswordService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsuarioService
{
    public function crear(Entidad $entidad, array $datos): User
    {
        $username = Str::slug($datos['nombres'].'.'.$datos['apellidos'], '.');

        $user = User::create([
            ...$datos,
            'username' => $username,
            'password' => Hash::make(PasswordService::TEMPORAL),
            'estado' => true,
            'must_change_password' => true,
            'entidad_id' => $entidad->id,
        ]);

        $entidad->usuarios()->attach($user->id, ['estado' => true]);

        return $user;
    }

    public function actualizar(User $user, array $datos): User
    {
        $user->update($datos);

        return $user;
    }

    public function inhabilitar(User $user, Entidad $entidad, string $motivoBaja): void
    {
        $entidad->usuarios()->updateExistingPivot($user->id, ['estado' => false]);

        $user->update([
            'estado' => false,
            'motivo_baja' => $motivoBaja,
        ]);

        $user->delete();
    }
}
