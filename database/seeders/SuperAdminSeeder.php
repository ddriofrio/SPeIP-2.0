<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $rol = Rol::where('nombre_rol', 'super_administrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'superadmin@snp.ec'],
            [
                'cedula'               => '0000000000',
                'nombres'              => 'Super',
                'apellidos'            => 'Administrador',
                'username'             => 'superadmin',
                'email'                => 'superadmin@snp.ec',
                'telefono'             => null,
                'cargo'                => 'Administrador SNP',
                'password'             => Hash::make('Admin@2025!'),
                'estado'               => true,
                'must_change_password' => true,
                'rol_id'               => $rol->id,
                'entidad_id'           => null,
            ]
        );
    }
}