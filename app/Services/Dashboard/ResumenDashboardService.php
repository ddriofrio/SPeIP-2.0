<?php

namespace App\Services\Dashboard;

use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ResumenDashboardService
{
    private const ESTADOS_SEGUIMIENTO = [
        'aprobado' => 'Aprobados',
        'en_revision' => 'En revisión',
        'sin_revisar' => 'Sin revisar',
    ];

    /**
     * Calcula indicadores según el alcance del actor: global para superadmin,
     * limitado a su entidad para cualquier otro rol.
     *
     * @return array<string, int|float|string|array<string, int>>
     */
    public function para(User $usuario): array
    {
        $esSuperAdmin = $usuario->esSuperAdmin();
        $entidadId = $esSuperAdmin ? null : $usuario->entidad_id;
        $nombreAlcance = $esSuperAdmin
            ? 'Todas las entidades'
            : ($usuario->entidad?->razon_social ?? 'Sin entidad asignada');

        return $this->resumen($esSuperAdmin, $esSuperAdmin, $entidadId, $nombreAlcance);
    }

    /**
     * @return array<string, int|float|string|array<string, int>>
     */
    private function resumen(
        bool $esSuperAdmin,
        bool $esNacional,
        ?int $entidadId,
        string $nombreAlcance,
    ): array {
        $proyectos = $this->limitar(Proyecto::query(), $esNacional, $entidadId, 'user');
        $planes = PlanInstitucional::query()
            ->when(! $esNacional, fn ($query) => $query->where('entidad_id', $entidadId ?? 0));
        $metas = $this->limitar(Meta::query(), $esNacional, $entidadId, 'proyecto.user');
        $indicadores = $this->limitar(Indicador::query(), $esNacional, $entidadId, 'meta.proyecto.user');
        $distribucionProyectos = $this->distribucionProyectos($proyectos, $esSuperAdmin);

        $entidades = Entidad::query()
            ->when(! $esNacional, fn ($query) => $query
                ->whereKey($entidadId ?? 0));
        $usuariosActivos = User::query()->where('estado', true)
            ->when($entidadId, fn ($query) => $query->where('entidad_id', $entidadId))
            ->when(! $esNacional && ! $entidadId, fn ($query) => $query
                ->where('entidad_id', 0));
        $seguimientos = $this->limitar(
            SeguimientoPlanificacion::query(),
            $esNacional,
            $entidadId,
            'proyecto.user',
        );
        $porcentajeMetas = $metas->get(['linea_base', 'valor_actual', 'valor_esperado'])
            ->map(fn (Meta $meta) => $this->progresoMeta($meta))
            ->average();

        $estadosSeguimiento = [];
        foreach (array_keys(self::ESTADOS_SEGUIMIENTO) as $estado) {
            $estadosSeguimiento[$estado] = (clone $seguimientos)->where('estado_informe', $estado)->count();
        }
        $totalSeguimientos = array_sum($estadosSeguimiento);
        $totalPorEstado = [];
        foreach (self::ESTADOS_SEGUIMIENTO as $estado => $nombre) {
            $totalPorEstado[] = [
                'estado' => $estado,
                'nombre' => $nombre,
                'total' => $estadosSeguimiento[$estado],
                'porcentaje' => $totalSeguimientos > 0
                    ? round(($estadosSeguimiento[$estado] / $totalSeguimientos) * 100)
                    : 0,
            ];
        }

        $totalProyectos = (clone $proyectos)->count();
        $totalMetas = (clone $metas)->count();
        $totalIndicadores = (clone $indicadores)->count();

        return [
            'es_superadmin' => $esSuperAdmin,
            'es_nacional' => $esNacional,
            'entidad_nombre' => $nombreAlcance,
            'total_entidades' => $entidades->count(),
            'usuarios_activos' => $usuariosActivos->count(),
            'total_proyectos' => $totalProyectos,
            'proyectos_activos' => (clone $proyectos)->where('estado', true)->count(),
            'planes_activos' => (clone $planes)->where('estado', true)->count(),
            'total_metas' => $totalMetas,
            'cumplimiento_metas' => $porcentajeMetas === null ? 0 : round((float) $porcentajeMetas, 1),
            'total_indicadores' => $totalIndicadores,
            'seguimientos_por_estado' => $estadosSeguimiento,
            'total_seguimientos' => $totalSeguimientos,
            'seguimientos_grafico' => $totalPorEstado,
            'distribucion_proyectos' => $distribucionProyectos,
        ];
    }

    private function distribucionProyectos(Builder $proyectos, bool $esSuperAdmin): array
    {
        if ($esSuperAdmin) {
            $items = (clone $proyectos)
                ->join('users as responsables', 'responsables.id', '=', 'proyectos.user_id')
                ->join('entidades', 'entidades.id', '=', 'responsables.entidad_id')
                ->whereNull('entidades.deleted_at')
                ->select('entidades.razon_social as nombre')
                ->selectRaw('COUNT(proyectos.id) as total')
                ->groupBy('entidades.id', 'entidades.razon_social')
                ->orderByDesc('total')
                ->limit(8)
                ->get()
                ->map(fn ($entidad) => [
                    'nombre' => $entidad->nombre,
                    'detalle' => null,
                    'total' => (int) $entidad->total,
                ])
                ->all();

            return [
                'titulo' => 'Proyectos por entidad',
                'descripcion' => 'Cantidad de proyectos registrados en cada entidad del alcance.',
                'items' => $items,
            ];
        }

        $conteosPorTipo = (clone $proyectos)
            ->select('tipo_proyecto')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('tipo_proyecto')
            ->pluck('total', 'tipo_proyecto');

        $items = collect(Proyecto::tipos())
            ->map(fn ($descripcion, $tipo) => [
                'nombre' => $tipo,
                'detalle' => $descripcion,
                'total' => (int) ($conteosPorTipo[$tipo] ?? 0),
            ])
            ->filter(fn (array $item) => $item['total'] > 0)
            ->values()
            ->all();

        return [
            'titulo' => 'Proyectos por tipo',
            'descripcion' => 'Cantidad de proyectos de tu entidad, agrupados por su clasificación.',
            'items' => $items,
        ];
    }

    private function limitar(Builder $consulta, bool $esNacional, ?int $entidadId, string $relacion): Builder
    {
        if ($esNacional) {
            return $consulta;
        }

        return $consulta->whereHas($relacion, function (Builder $usuario) use ($entidadId): void {
            $usuario->where('entidad_id', $entidadId ?? 0);
        });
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
