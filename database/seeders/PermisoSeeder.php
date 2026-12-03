<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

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
            ['nombre_permiso' => 'Ver OEI',                'accion' => 'oei.ver'],
            ['nombre_permiso' => 'Ver metas',              'accion' => 'metas.ver'],
            ['nombre_permiso' => 'Ver indicadores',        'accion' => 'indicadores.ver'],
            ['nombre_permiso' => 'Registrar seguimientos', 'accion' => 'seguimientos.registrar'],
            ['nombre_permiso' => 'Ver seguimientos',       'accion' => 'seguimientos.ver'],
            ['nombre_permiso' => 'Observar seguimientos',  'accion' => 'seguimientos.observar'],
            ['nombre_permiso' => 'Aprobar seguimientos',   'accion' => 'seguimientos.aprobar'],
            ['nombre_permiso' => 'Editar seguimientos',    'accion' => 'seguimientos.editar'],
            ['nombre_permiso' => 'Eliminar seguimientos',  'accion' => 'seguimientos.eliminar'],
            ['nombre_permiso' => 'Consultar bitácora',     'accion' => 'bitacora.ver'],
            ['nombre_permiso' => 'Gestionar informes de auditoría', 'accion' => 'auditorias.informes.gestionar'],
        ];

        foreach ($permisos as $p) {
            Permiso::updateOrCreate(['accion' => $p['accion']], array_merge($p, ['estado_permiso' => true]));
        }

        $superAdmin = Rol::where('nombre_rol', 'super_administrador')->first();
        $administrador = Rol::where('nombre_rol', 'administrador')->first();
        $operativo = Rol::where('nombre_rol', 'operativo')->first();
        $auditor = Rol::where('nombre_rol', 'auditor')->first();
        $revisor = Rol::where('nombre_rol', 'revisor_institucional')->first();
        $auditorInterno = Rol::where('nombre_rol', 'auditor_interno')->first();

        $todos = Permiso::pluck('id')->toArray();
        $soloVer = Permiso::where('accion', 'like', '%.ver')->pluck('id')->toArray();
        $adminIds = Permiso::whereIn('accion', [
            'usuarios.ver', 'usuarios.crear', 'usuarios.editar', 'usuarios.inhabilitar',
            'planes.ver', 'planes.crear', 'planes.editar',
            'proyectos.ver', 'proyectos.crear', 'proyectos.editar',
            'ods.ver', 'opnd.ver', 'oei.ver', 'metas.ver', 'indicadores.ver',
            'seguimientos.ver',
        ])->pluck('id')->toArray();
        $operativoIds = Permiso::whereIn('accion', [
            'planes.ver', 'planes.crear', 'planes.editar',
            'proyectos.ver', 'proyectos.crear', 'proyectos.editar',
            'ods.ver', 'opnd.ver', 'oei.ver', 'metas.ver', 'indicadores.ver',
        ])->pluck('id')->toArray();
        $revisorIds = Permiso::whereIn('accion', [
            'planes.ver', 'proyectos.ver', 'ods.ver', 'opnd.ver', 'oei.ver', 'metas.ver', 'indicadores.ver',
            'seguimientos.registrar', 'seguimientos.ver', 'seguimientos.observar', 'seguimientos.aprobar',
            'seguimientos.editar', 'seguimientos.eliminar',
        ])->pluck('id')->toArray();
        $auditorInternoIds = Permiso::whereIn('accion', [
            'planes.ver', 'proyectos.ver', 'ods.ver', 'opnd.ver', 'oei.ver', 'metas.ver', 'indicadores.ver',
            'bitacora.ver', 'auditorias.informes.gestionar', 'seguimientos.ver',
        ])->pluck('id')->toArray();

        $superAdmin->permisos()->sync($todos);
        $administrador->permisos()->sync($adminIds);
        $operativo->permisos()->sync($operativoIds);
        $auditor->permisos()->sync($soloVer);
        $revisor->permisos()->sync($revisorIds);
        $auditorInterno->permisos()->sync($auditorInternoIds);
    }
}
