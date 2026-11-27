<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre_rol' => 'super_administrador', 'descripcion' => 'Acceso total al sistema (SNP).'],
            ['nombre_rol' => 'administrador',        'descripcion' => 'Administra usuarios de su entidad.'],
            ['nombre_rol' => 'operativo',            'descripcion' => 'Gestiona proyectos y planes de su entidad.'],
            ['nombre_rol' => 'auditor',              'descripcion' => 'Solo lectura.'],
            ['nombre_rol' => 'revisor_institucional', 'descripcion' => 'Revisa y aprueba el seguimiento de su entidad.'],
            ['nombre_rol' => 'auditor_interno',        'descripcion' => 'Consulta la trazabilidad y gestiona informes de auditoría de su entidad.'],
        ];

        foreach ($roles as $rol) {
            Rol::updateOrCreate(['nombre_rol' => $rol['nombre_rol']], $rol);
        }
    }
}
