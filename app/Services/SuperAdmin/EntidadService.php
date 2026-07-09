<?php

namespace App\Services\SuperAdmin;

use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use App\Services\PasswordService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EntidadService
{
    public function __construct(private readonly PasswordService $passwordService) {}

    public function crear(array $datos): Entidad
    {
        return Entidad::create([
            ...$datos,
            'estado' => true,
        ]);
    }

    public function actualizar(Entidad $entidad, array $datos): Entidad
    {
        $entidad->update($datos);

        return $entidad;
    }

    public function inhabilitar(Entidad $entidad, string $motivoBaja): void
    {
        User::where('entidad_id', $entidad->id)->update(['estado' => false]);

        $userIds = User::where('entidad_id', $entidad->id)->pluck('id')->toArray();
        if (! empty($userIds)) {
            $entidad->usuarios()->updateExistingPivot($userIds, ['estado' => false]);
        }

        $entidad->update([
            'estado' => false,
            'motivo_baja' => $motivoBaja,
        ]);

        $entidad->delete();
    }

    public function crearAdministrador(Entidad $entidad, array $datos): User
    {
        $rol = Rol::where('nombre_rol', 'administrador')->firstOrFail();
        $username = Str::slug($datos['nombres'].'.'.$datos['apellidos'], '.');

        $admin = User::create([
            ...$datos,
            'username' => $username,
            'password' => Hash::make(PasswordService::TEMPORAL),
            'estado' => true,
            'must_change_password' => true,
            'rol_id' => $rol->id,
            'entidad_id' => $entidad->id,
        ]);

        $entidad->usuarios()->attach($admin->id, ['estado' => true]);

        return $admin;
    }

    public function actualizarAdministrador(User $admin, array $datos): User
    {
        $admin->update($datos);

        return $admin;
    }

    public function resetearPasswordAdmin(User $admin): string
    {
        return $this->passwordService->resetear($admin);
    }
}
