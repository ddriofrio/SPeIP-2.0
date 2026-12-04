<?php

namespace App\Services\Dashboard;

use App\Models\Bitacora;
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
    private const MODULOS_BITACORA = [
        'plan' => 'Planes institucionales',
        'opnd' => 'Objetivos nacionales (OPND)',
        'oei' => 'Objetivos estratégicos (OEI)',
        'proyecto' => 'Proyectos',
        'meta' => 'Metas',
        'indicador' => 'Indicadores',
        'seguimiento' => 'Seguimientos',
        'autenticacion' => 'Accesos',
        'superadmin' => 'Administración nacional',
        'admin' => 'Administración institucional',
        'sistema' => 'Sistema',
    ];

    /**
     * Calcula indicadores según el alcance del actor: global para superadmin,
     * limitado a su entidad para cualquier otro rol.
     *
     * @return array<string, int|float|string|array<string, int>>
     */
    public function para(User $usuario, array $filtros = []): array
    {
        $esSuperAdmin = $usuario->esSuperAdmin();
        $entidadId = $esSuperAdmin
            ? (isset($filtros['entidad_id']) ? (int) $filtros['entidad_id'] : null)
            : $usuario->entidad_id;
        $tipoEntidad = $esSuperAdmin ? ($filtros['tipo_entidad'] ?? null) : null;
        $modulo = $esSuperAdmin ? ($filtros['modulo'] ?? null) : null;
        $esNacional = $esSuperAdmin && $entidadId === null && $tipoEntidad === null;
        $entidadSeleccionada = $entidadId ? Entidad::find($entidadId) : null;
        $nombreAlcance = $entidadSeleccionada?->razon_social
            ?? ($tipoEntidad ?? 'Todas las entidades');

        $resumen = $this->resumen($esNacional, $entidadId, $nombreAlcance, true, $tipoEntidad, $modulo);

        if (! $esSuperAdmin) {
            return $resumen;
        }

        $resumen['es_superadmin'] = true;
        $resumen['filtros'] = [
            'entidad_id' => $entidadId,
            'tipo_entidad' => $tipoEntidad,
            'modulo' => $modulo,
        ];
        $resumen['entidades_filtro'] = Entidad::query()
            ->where('estado', true)
            ->when($tipoEntidad, fn ($query) => $query->where('tipo_entidad', $tipoEntidad))
            ->orderBy('razon_social')
            ->get(['id', 'razon_social']);
        $resumen['tipos_entidad_filtro'] = Entidad::query()
            ->where('estado', true)
            ->select('tipo_entidad')
            ->distinct()
            ->orderBy('tipo_entidad')
            ->pluck('tipo_entidad');
        $resumen['modulos_filtro'] = self::MODULOS_BITACORA;
        $resumen['actividad_por_modulo'] = $this->actividadPorModulo($entidadId, $tipoEntidad, $modulo);
        $resumen['actividad_reciente'] = $this->actividadReciente($entidadId, $tipoEntidad, $modulo);
        $resumen['proyectos_recientes'] = $this->proyectosRecientes($entidadId, $tipoEntidad);

        return $resumen;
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
    private function resumen(
        bool $esNacional,
        ?int $entidadId,
        string $nombreAlcance,
        bool $datosPrivados = true,
        ?string $tipoEntidad = null,
        ?string $modulo = null,
    ): array {
        $proyectos = $this->limitar(Proyecto::query(), $esNacional, $entidadId, 'user', $tipoEntidad);
        $metas = $this->limitar(Meta::query(), $esNacional, $entidadId, 'proyecto.user', $tipoEntidad);
        $indicadores = $this->limitar(Indicador::query(), $esNacional, $entidadId, 'meta.proyecto.user', $tipoEntidad);

        $entidades = Entidad::query()
            ->when(! $esNacional, fn ($query) => $query->when($entidadId, fn ($query) => $query->whereKey($entidadId)))
            ->when($tipoEntidad, fn ($query) => $query->where('tipo_entidad', $tipoEntidad));
        $usuariosActivos = User::query()->where('estado', true)
            ->when($entidadId, fn ($query) => $query->where('entidad_id', $entidadId))
            ->when($tipoEntidad, fn ($query) => $query->whereHas('entidad', fn ($query) => $query->where('tipo_entidad', $tipoEntidad)))
            ->when(! $esNacional && ! $entidadId && ! $tipoEntidad, fn ($query) => $query->where('entidad_id', 0));
        $estadosSeguimiento = [];
        $porcentajeMetas = null;
        if ($datosPrivados) {
            $seguimientos = $this->limitar(SeguimientoPlanificacion::query(), $esNacional, $entidadId, 'proyecto.user', $tipoEntidad);
            if (in_array($modulo, ['proyecto', 'meta', 'indicador'], true)) {
                $seguimientos->where('tipo_modulo', $modulo);
            }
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
            ->when($entidadId, fn ($query) => $query->where('planes_institucionales.entidad_id', $entidadId))
            ->when($tipoEntidad, fn ($query) => $query->join('entidades', 'entidades.id', '=', 'planes_institucionales.entidad_id')->where('entidades.tipo_entidad', $tipoEntidad))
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

    private function limitar(Builder $consulta, bool $esNacional, ?int $entidadId, string $relacion, ?string $tipoEntidad = null): Builder
    {
        if ($esNacional && ! $tipoEntidad) {
            return $consulta;
        }

        return $consulta->whereHas($relacion, function (Builder $usuario) use ($entidadId, $tipoEntidad): void {
            $usuario->when($entidadId, fn ($query) => $query->where('entidad_id', $entidadId))
                ->when($tipoEntidad, fn ($query) => $query->whereHas('entidad', fn ($entidad) => $entidad->where('tipo_entidad', $tipoEntidad)))
                ->when(! $entidadId && ! $tipoEntidad, fn ($query) => $query->where('entidad_id', 0));
        });
    }

    private function actividadPorModulo(?int $entidadId, ?string $tipoEntidad, ?string $modulo): array
    {
        return Bitacora::query()
            ->select('modulo', DB::raw('count(*) as total'))
            ->when($entidadId, fn ($query) => $query->where('entidad_id', $entidadId))
            ->when($tipoEntidad, fn ($query) => $query->whereHas('entidad', fn ($entidad) => $entidad->where('tipo_entidad', $tipoEntidad)))
            ->when($modulo, fn ($query) => $query->where('modulo', $modulo))
            ->groupBy('modulo')
            ->orderByDesc('total')
            ->get()
            ->map(fn (Bitacora $evento) => [
                'modulo' => $evento->modulo,
                'nombre' => self::MODULOS_BITACORA[$evento->modulo] ?? ucfirst($evento->modulo),
                'total' => (int) $evento->total,
            ])
            ->all();
    }

    private function actividadReciente(?int $entidadId, ?string $tipoEntidad, ?string $modulo)
    {
        return Bitacora::query()
            ->with(['usuario:id,nombres,apellidos', 'entidad:id,razon_social'])
            ->when($entidadId, fn ($query) => $query->where('entidad_id', $entidadId))
            ->when($tipoEntidad, fn ($query) => $query->whereHas('entidad', fn ($entidad) => $entidad->where('tipo_entidad', $tipoEntidad)))
            ->when($modulo, fn ($query) => $query->where('modulo', $modulo))
            ->latest()
            ->limit(6)
            ->get();
    }

    private function proyectosRecientes(?int $entidadId, ?string $tipoEntidad)
    {
        return Proyecto::query()
            ->with(['user.entidad:id,razon_social'])
            ->when($entidadId, fn ($query) => $query->whereHas('user', fn ($user) => $user->where('entidad_id', $entidadId)))
            ->when($tipoEntidad, fn ($query) => $query->whereHas('user.entidad', fn ($entidad) => $entidad->where('tipo_entidad', $tipoEntidad)))
            ->latest()
            ->limit(5)
            ->get(['id', 'user_id', 'nombre', 'estado', 'monto_total', 'created_at']);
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
