<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre_rol' => 'super_administrador', 'descripcion' => 'Acceso total al sistema (SNP).'],
            ['nombre_rol' => 'administrador',        'descripcion' => 'Administra usuarios de su entidad.'],
            ['nombre_rol' => 'operativo',            'descripcion' => 'Gestiona proyectos y planes de su entidad.'],
            ['nombre_rol' => 'auditor',              'descripcion' => 'Solo lectura.'],
        ];

        foreach ($roles as $rol) {
            Rol::updateOrCreate(['nombre_rol' => $rol['nombre_rol']], $rol);
        }
    }
}