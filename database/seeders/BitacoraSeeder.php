<?php

namespace Database\Seeders;

use App\Models\Bitacora;
use App\Models\Entidad;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BitacoraSeeder extends Seeder
{
    private const MARCA_DEMO = 'SPeIP-SEED: bitacora';

    public function run(): void
    {
        // Permite volver a ejecutar el seeder sin duplicar eventos de demostración.
        Bitacora::query()->where('user_agent', 'like', self::MARCA_DEMO.'%')->delete();

        $total = 0;
        $entidades = Entidad::query()->with('usuarios.rol')->orderBy('id')->get();

        foreach ($entidades as $entidad) {
            $usuarios = $entidad->usuarios->keyBy(fn (User $usuario) => $usuario->rol->nombre_rol);
            $operativo = $usuarios->get('operativo');
            $revisor = $usuarios->get('revisor_institucional');
            $auditorInterno = $usuarios->get('auditor_interno');
            $administrador = $usuarios->get('administrador');

            if ($administrador) {
                $this->registrar($administrador, $entidad, 'autenticacion', 'inicio de sesión', 'POST', 'login', '/login', 302, -18);
                $total++;
            }

            if ($operativo) {
                $this->registrar($operativo, $entidad, 'proyecto', 'actualizar', 'PUT', 'planificacion.proyecto.update', '/planificacion/proyectos/1', 302, -12);
                $this->registrar($operativo, $entidad, 'indicador', 'actualizar', 'PUT', 'planificacion.indicador.update', '/planificacion/indicadores/1', 302, -7);
                $total += 2;
            }

            if ($revisor) {
                $this->registrar($revisor, $entidad, 'seguimiento', 'actualizar', 'PUT', 'planificacion.seguimiento.update', '/planificacion/seguimientos/1', 302, -4);
                $total++;
            }

            if ($auditorInterno) {
                $this->registrar($auditorInterno, $entidad, 'seguimiento', 'consultar', 'GET', 'planificacion.seguimiento.index', '/planificacion/seguimientos', 200, -1);
                $total++;
            }
        }

        $superadmin = User::query()->whereHas('rol', fn ($query) => $query->where('nombre_rol', 'super_administrador'))->first();
        if ($superadmin) {
            $this->registrar($superadmin, null, 'superadmin', 'consultar', 'GET', 'superadmin.entidades.index', '/superadmin/entidades', 200, -2);
            $total++;
        }

        $this->command?->info("{$total} eventos de bitácora de demostración creados.");
    }

    private function registrar(
        User $usuario,
        ?Entidad $entidad,
        string $modulo,
        string $accion,
        string $metodo,
        string $ruta,
        string $url,
        int $codigoRespuesta,
        int $haceDias,
    ): void {
        $fecha = Carbon::now()->addDays($haceDias)->setTime(9 + (abs($haceDias) % 8), 15, 0);

        $evento = Bitacora::create([
            'usuario_id' => $usuario->id,
            'entidad_id' => $entidad?->id,
            'modulo' => $modulo,
            'accion' => $accion,
            'metodo_http' => $metodo,
            'ruta' => $ruta,
            'url' => $url,
            'codigo_respuesta' => $codigoRespuesta,
            'ip' => '192.0.2.'.(abs($haceDias) + 10),
            'user_agent' => self::MARCA_DEMO.' | actividad de ejemplo',
        ]);

        $evento->forceFill(['created_at' => $fecha, 'updated_at' => $fecha])->save();
    }
}
