<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permiso;
use App\Models\Rol;

class PermisoSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            ['nombre_permiso' => 'Ver entidades',         'accion' => 'entidades.ver'],
            ['nombre_permiso' => 'Crear entidades',       'accion' => 'entidades.crear'],
            ['nombre_permiso' => 'Editar entidades',      'accion' => 'entidades.editar'],
            ['nombre_permiso' => 'Inhabilitar entidades', 'accion' => 'entidades.inhabilitar'],
            ['nombre_permiso' => 'Ver usuarios',          'accion' => 'usuarios.ver'],
            ['nombre_permiso' => 'Crear usuarios',        'accion' => 'usuarios.crear'],
            ['nombre_permiso' => 'Editar usuarios',       'accion' => 'usuarios.editar'],
            ['nombre_permiso' => 'Inhabilitar usuarios',  'accion' => 'usuarios.inhabilitar'],
            ['nombre_permiso' => 'Ver planes',            'accion' => 'planes.ver'],
            ['nombre_permiso' => 'Crear planes',          'accion' => 'planes.crear'],
            ['nombre_permiso' => 'Editar planes',         'accion' => 'planes.editar'],
            ['nombre_permiso' => 'Ver proyectos',         'accion' => 'proyectos.ver'],
            ['nombre_permiso' => 'Crear proyectos',       'accion' => 'proyectos.crear'],
            ['nombre_permiso' => 'Editar proyectos',      'accion' => 'proyectos.editar'],
            ['nombre_permiso' => 'Ver ODS',               'accion' => 'ods.ver'],
            ['nombre_permiso' => 'Ver OPND',              'accion' => 'opnd.ver'],
        ];

        foreach ($permisos as $p) {
            Permiso::updateOrCreate(['accion' => $p['accion']], array_merge($p, ['estado_permiso' => true]));
        }

        $superAdmin    = Rol::where('nombre_rol', 'super_administrador')->first();
        $administrador = Rol::where('nombre_rol', 'administrador')->first();
        $operativo     = Rol::where('nombre_rol', 'operativo')->first();
        $auditor       = Rol::where('nombre_rol', 'auditor')->first();

        $todos         = Permiso::pluck('id')->toArray();
        $soloVer       = Permiso::where('accion', 'like', '%.ver')->pluck('id')->toArray();
        $adminIds      = Permiso::whereIn('accion', [
            'usuarios.ver','usuarios.crear','usuarios.editar','usuarios.inhabilitar',
            'planes.ver','planes.crear','planes.editar',
            'proyectos.ver','proyectos.crear','proyectos.editar',
            'ods.ver','opnd.ver',
        ])->pluck('id')->toArray();
        $operativoIds  = Permiso::whereIn('accion', [
            'planes.ver','planes.crear','planes.editar',
            'proyectos.ver','proyectos.crear','proyectos.editar',
            'ods.ver','opnd.ver',
        ])->pluck('id')->toArray();

        $superAdmin->permisos()->sync($todos);
        $administrador->permisos()->sync($adminIds);
        $operativo->permisos()->sync($operativoIds);
        $auditor->permisos()->sync($soloVer);
    }
}