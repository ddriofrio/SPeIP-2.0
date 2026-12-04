<?php

namespace App\Services\Dashboard;

use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ResumenDashboardService
{
    /**
     * Calcula indicadores según el alcance del actor: global para superadmin,
     * limitado a su entidad para cualquier otro rol.
     *
     * @return array<string, int|float|string|array<string, int>>
     */
    public function para(User $usuario): array
    {
        $esNacional = $usuario->esSuperAdmin();
        $entidadId = $usuario->entidad_id;
        $nombreAlcance = $esNacional ? 'Todas las entidades' : ($usuario->entidad?->razon_social ?? 'Mi entidad');

        return $this->resumen($esNacional, $entidadId, $nombreAlcance);
    }

    /** @return array<string, int|float> */
    public function publico(): array
    {
        $resumen = $this->resumen(true, null, 'Ecuador', false);

        return [
            'instituciones_activas' => Entidad::query()->where('estado', true)->count(),
            'usuarios_activos' => $resumen['usuarios_activos'],
            'proyectos_registrados' => $resumen['total_proyectos'],
            'metas_registradas' => $resumen['total_metas'],
            'alineaciones_ods' => $resumen['alineaciones_ods'],
        ];
    }

    /**
     * @return array<string, int|float|string|array<string, int>>
     */
    private function resumen(bool $esNacional, ?int $entidadId, string $nombreAlcance, bool $datosPrivados = true): array
    {
        $proyectos = $this->limitar(Proyecto::query(), $esNacional, $entidadId, 'user');
        $metas = $this->limitar(Meta::query(), $esNacional, $entidadId, 'proyecto.user');
        $indicadores = $this->limitar(Indicador::query(), $esNacional, $entidadId, 'meta.proyecto.user');

        $entidades = Entidad::query()->when(! $esNacional, fn ($query) => $query->whereKey($entidadId ?? 0));
        $usuariosActivos = User::query()->where('estado', true)
            ->when(! $esNacional, fn ($query) => $query->where('entidad_id', $entidadId ?? 0));
        $estadosSeguimiento = [];
        $porcentajeMetas = null;
        if ($datosPrivados) {
            $seguimientos = $this->limitar(SeguimientoPlanificacion::query(), $esNacional, $entidadId, 'proyecto.user');
            $porcentajeMetas = $metas->get(['linea_base', 'valor_actual', 'valor_esperado'])
                ->map(fn (Meta $meta) => $this->progresoMeta($meta))
                ->average();

            foreach (['sin_revisar', 'en_revision', 'observado', 'aprobado'] as $estado) {
                $estadosSeguimiento[$estado] = (clone $seguimientos)->where('estado_informe', $estado)->count();
            }
        }

        $alineacionesOds = DB::table('plan_ods')
            ->join('planes_institucionales', 'planes_institucionales.id', '=', 'plan_ods.plan_id')
            ->join('ods_entidad', 'ods_entidad.id', '=', 'plan_ods.ods_id')
            ->whereNull('planes_institucionales.deleted_at')
            ->whereNull('ods_entidad.deleted_at')
            ->when(! $esNacional, fn ($query) => $query->where('planes_institucionales.entidad_id', $entidadId ?? 0))
            ->count();

        return [
            'es_nacional' => $esNacional,
            'entidad_nombre' => $nombreAlcance,
            'total_entidades' => $entidades->count(),
            'usuarios_activos' => $usuariosActivos->count(),
            'total_proyectos' => (clone $proyectos)->count(),
            'proyectos_activos' => (clone $proyectos)->where('estado', true)->count(),
            'total_metas' => (clone $metas)->count(),
            'cumplimiento_metas' => $porcentajeMetas === null ? 0 : round((float) $porcentajeMetas, 1),
            'total_indicadores' => (clone $indicadores)->count(),
            'alineaciones_ods' => $alineacionesOds,
            'seguimientos_por_estado' => $estadosSeguimiento,
        ];
    }

    private function limitar(Builder $consulta, bool $esNacional, ?int $entidadId, string $relacion): Builder
    {
        if ($esNacional) {
            return $consulta;
        }

        return $consulta->whereHas($relacion, fn (Builder $usuario) => $usuario->where('entidad_id', $entidadId ?? 0));
    }

    private function progresoMeta(Meta $meta): float
    {
        $base = (float) $meta->linea_base;
        $actual = (float) $meta->valor_actual;
        $esperado = (float) $meta->valor_esperado;
        $rango = $esperado - $base;

        if (abs($rango) < 0.000001) {
            return abs($actual - $esperado) < 0.000001 ? 100 : 0;
        }

        return min(100, max(0, (($actual - $base) / $rango) * 100));
    }
}
