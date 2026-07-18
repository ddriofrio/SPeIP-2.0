<?php

namespace Database\Seeders;

use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use App\Services\PasswordService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Entidades públicas reales de Ecuador, cada una con su Administrador y su
 * Usuario Operativo. Los RUC y nombres son reales (verificados con el
 * SRI); las personas asignadas como Administrador/Operativo son de
 * prueba, no funcionarios reales. Reemplaza a los antiguos seeders
 * "[DEMO]": aquí no se usa ningún prefijo ni entidad inventada. Usa
 * updateOrCreate por RUC/email, así que es seguro volver a correrlo.
 *
 * Contraseña temporal de todos los usuarios creados aquí:
 * PasswordService::TEMPORAL ("Clave123"), con must_change_password = true.
 */
class EntidadesPublicasSeeder extends Seeder
{
    private const ENTIDADES = [
        [
            'ruc' => '1760000900001',
            'razon_social' => 'Ministerio de Economía y Finanzas',
            'dominio' => 'finanzas.gob.ec',
            'slug' => 'mef',
            'admin' => ['cedula' => '1700000101', 'nombres' => 'Carlos Andrés', 'apellidos' => 'Salazar Vega', 'cargo' => 'Director/a Administrativo/a'],
            'operativo' => ['cedula' => '1700000102', 'nombres' => 'María Fernanda', 'apellidos' => 'Torres Cabrera', 'cargo' => 'Analista de Planificación'],
        ],
        [
            'ruc' => '1760001120001',
            'razon_social' => 'Ministerio de Salud Pública',
            'dominio' => 'salud.gob.ec',
            'slug' => 'msp',
            'admin' => ['cedula' => '1700000103', 'nombres' => 'Diego Alejandro', 'apellidos' => 'Ramírez Ponce', 'cargo' => 'Director/a Administrativo/a'],
            'operativo' => ['cedula' => '1700000104', 'nombres' => 'Gabriela Estefanía', 'apellidos' => 'Morales Reyes', 'cargo' => 'Analista de Planificación'],
        ],
        [
            'ruc' => '1760001040001',
            'razon_social' => 'Ministerio de Educación',
            'dominio' => 'educacion.gob.ec',
            'slug' => 'mineduc',
            'admin' => ['cedula' => '1700000105', 'nombres' => 'Paúl Sebastián', 'apellidos' => 'Chávez Aguilar', 'cargo' => 'Director/a Administrativo/a'],
            'operativo' => ['cedula' => '1700000106', 'nombres' => 'Andrea Nicole', 'apellidos' => 'Herrera Salinas', 'cargo' => 'Analista de Planificación'],
        ],
        [
            'ruc' => '1768150940001',
            'razon_social' => 'Ministerio del Trabajo',
            'dominio' => 'trabajo.gob.ec',
            'slug' => 'mdt',
            'admin' => ['cedula' => '1700000107', 'nombres' => 'Jorge Luis', 'apellidos' => 'Peñafiel Ortiz', 'cargo' => 'Director/a Administrativo/a'],
            'operativo' => ['cedula' => '1700000108', 'nombres' => 'Valeria Isabel', 'apellidos' => 'Guerrero Naranjo', 'cargo' => 'Analista de Planificación'],
        ],
    ];

    public function run(): void
    {
        $rolAdmin = Rol::where('nombre_rol', 'administrador')->firstOrFail();
        $rolOperativo = Rol::where('nombre_rol', 'operativo')->firstOrFail();

        foreach (self::ENTIDADES as $datos) {
            $entidad = Entidad::updateOrCreate(
                ['ruc' => $datos['ruc']],
                [
                    'razon_social' => $datos['razon_social'],
                    'tipo_entidad' => 'Función Ejecutiva',
                    'correo_institucional' => "info@{$datos['dominio']}",
                    'estado' => true,
                ]
            );

            $admin = $this->crearUsuario($entidad, $rolAdmin, $datos['slug'], $datos['dominio'], $datos['admin']);
            $operativo = $this->crearUsuario($entidad, $rolOperativo, $datos['slug'], $datos['dominio'], $datos['operativo']);

            $this->command?->info("{$entidad->razon_social}: administrador \"{$admin->email}\", operativo \"{$operativo->email}\".");
        }
    }

    private function crearUsuario(Entidad $entidad, Rol $rol, string $slug, string $dominio, array $datos): User
    {
        $prefijo = $rol->nombre_rol === 'administrador' ? 'administrador' : 'operativo';
        $email = "{$prefijo}.{$slug}@{$dominio}";

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'cedula' => $datos['cedula'],
                'nombres' => $datos['nombres'],
                'apellidos' => $datos['apellidos'],
                'username' => "{$prefijo}.{$slug}",
                'telefono' => null,
                'cargo' => $datos['cargo'],
                'password' => Hash::make(PasswordService::TEMPORAL),
                'estado' => true,
                'must_change_password' => true,
                'rol_id' => $rol->id,
                'entidad_id' => $entidad->id,
            ]
        );

        $entidad->usuarios()->syncWithoutDetaching([$user->id => ['estado' => true]]);

        return $user;
    }
}
