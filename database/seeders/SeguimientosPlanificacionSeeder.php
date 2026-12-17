<?php

namespace Database\Seeders;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class SeguimientosPlanificacionSeeder extends Seeder
{
    private const AVANCES_INDICADOR = [
        ['fecha' => '2026-03-31', 'avance' => 25, 'estado' => EstadoSeguimiento::SinRevisar],
        ['fecha' => '2026-06-30', 'avance' => 45, 'estado' => EstadoSeguimiento::EnRevision],
        ['fecha' => '2026-09-30', 'avance' => 70, 'estado' => EstadoSeguimiento::EnRevision],
        ['fecha' => '2026-12-01', 'avance' => 85, 'estado' => EstadoSeguimiento::Aprobado],
    ];

    public function run(): void
    {
        $operativos = User::query()
            ->whereHas('rol', fn ($query) => $query->where('nombre_rol', 'operativo'))
            ->whereIn('id', Proyecto::query()->select('user_id')->distinct())
            ->orderBy('entidad_id')
            ->get();

        foreach ($operativos as $indice => $usuario) {
            $revisor = User::query()
                ->where('entidad_id', $usuario->entidad_id)
                ->whereHas('rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))
                ->first();

            if (! $revisor) {
                continue;
            }

            $proyecto = Proyecto::query()
                ->with('metas.indicador')
                ->where('user_id', $usuario->id)
                ->orderBy('id')
                ->first();

            if (! $proyecto) {
                continue;
            }

            $meta = $proyecto->metas->first();
            $indicador = $meta?->indicador;

            $this->guardar($revisor, $proyecto, TipoModuloSeguimiento::Proyecto, null, null, [
                'fecha' => '2026-03-31',
                'avance' => 30 + ($indice * 3),
                'estado' => EstadoSeguimiento::SinRevisar,
                'observaciones' => 'Registro de demostración para el avance general del proyecto.',
            ]);

            if ($meta) {
                $this->guardar($revisor, $proyecto, TipoModuloSeguimiento::Meta, $meta, null, [
                    'fecha' => '2026-06-30',
                    'avance' => 50 + ($indice * 3),
                    'estado' => EstadoSeguimiento::EnRevision,
                    'observaciones' => 'Registro de demostración del avance de la meta.',
                ]);
            }

            if ($meta && $indicador) {
                foreach (self::AVANCES_INDICADOR as $avance) {
                    $this->guardar($revisor, $proyecto, TipoModuloSeguimiento::Indicador, $meta, $indicador->id, [
                        ...$avance,
                        'avance' => min(100, $avance['avance'] + ($indice * 2)),
                        'observaciones' => 'Registro de demostración del avance del indicador.',
                    ]);
                }
            }
        }

        $this->command?->info('Seguimientos de demostración creados o actualizados y asociados a los revisores institucionales.');
    }

    private function guardar(
        User $usuario,
        Proyecto $proyecto,
        TipoModuloSeguimiento $tipoModulo,
        ?Meta $meta,
        ?int $indicadorId,
        array $avance,
    ): void {
        $consulta = SeguimientoPlanificacion::withTrashed()
            ->where('tipo_modulo', $tipoModulo->value)
            ->where('proyecto_id', $proyecto->id)
            ->where('observaciones', 'like', 'Registro de demostración%')
            ->whereDate('fecha_seguimiento', $avance['fecha']);

        $meta === null
            ? $consulta->whereNull('meta_id')
            : $consulta->where('meta_id', $meta->id);

        $indicadorId === null
            ? $consulta->whereNull('indicador_id')
            : $consulta->where('indicador_id', $indicadorId);

        $seguimiento = $consulta->first() ?? new SeguimientoPlanificacion;
        $seguimiento->fill([
            'user_id' => $usuario->id,
            'tipo_modulo' => $tipoModulo,
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta?->id,
            'indicador_id' => $indicadorId,
            'avance_fisico' => $avance['avance'],
            'estado_informe' => $avance['estado'],
            'fecha_seguimiento' => $avance['fecha'],
            'observaciones' => $avance['observaciones'],
        ]);

        if ($seguimiento->trashed()) {
            $seguimiento->restore();
        } else {
            $seguimiento->save();
        }
    }
}
