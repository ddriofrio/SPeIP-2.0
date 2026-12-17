<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Exports\GenericReporteExport;
use App\Exports\ReporteGeneralExport;
use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Ods;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Reportes del Super Admin: puede reportar Entidades y Usuarios de todo
 * el sistema, además de la misma cadena de Planificación que ya tienen
 * Operativo/Administrador (Plan, ODS, OPND, OEI, Proyectos, Metas,
 * Indicadores) — pero con alcance global. El selector "Entidad" es
 * opcional: sin elegir ninguna, cada módulo muestra todo el sistema; al
 * elegir una entidad, todos los módulos (incluido el reporte general)
 * quedan filtrados a esa entidad.
 */
class ReporteController extends Controller
{
    public const MODULOS = [
        'entidad' => 'Entidades',
        'usuario' => 'Usuarios',
        'plan' => 'Plan Institucional',
        'ods' => 'ODS',
        'opnd' => 'OPND',
        'oei' => 'OEI',
        'proyecto' => 'Proyectos',
        'meta' => 'Metas',
        'indicador' => 'Indicadores',
    ];

    // ── PANTALLA ÚNICA ────────────────────────────────────────────────────────
    public function index()
    {
        return view('reportes.index', [
            'modulos' => self::MODULOS,
            'descargaUrl' => route('superadmin.reportes.descargar'),
            'tituloAlcance' => 'Cobertura nacional',
            'entidadNombre' => null,
            'mostrarFiltroEntidad' => true,
            'mostrarFiltroRegistro' => false,
            'registrosPorModulo' => [],
            'entidades' => Entidad::withTrashed()->orderBy('razon_social')->get()
                ->map(fn ($e) => ['id' => $e->id, 'label' => $e->razon_social]),
        ]);
    }

    // ── DESCARGAR (arma el PDF/Excel al vuelo, con datos actuales) ──────────
    public function descargar(Request $request)
    {
        $request->validate([
            'modulo' => ['required', 'in:general,'.implode(',', array_keys(self::MODULOS))],
            'formato' => ['required', 'in:pdf,excel'],
            'entidad_id' => ['nullable', 'integer', 'exists:entidades,id'],
        ]);

        $entidad = $request->filled('entidad_id')
            ? Entidad::withTrashed()->find($request->entidad_id)
            : null;

        if ($request->modulo === 'general') {
            return $this->descargarGeneral($entidad, $request->formato);
        }

        ['titulo' => $titulo, 'columnas' => $columnas, 'filas' => $filas] = $this->datosPara($request->modulo, $entidad);

        $nombreArchivo = $request->modulo.'_'.now()->format('Y-m-d_His').($request->formato === 'pdf' ? '.pdf' : '.xlsx');

        if ($request->formato === 'pdf') {
            return Pdf::loadView('reportes.pdf_generico', [
                'titulo' => $titulo,
                'columnas' => $columnas,
                'filas' => $filas,
                'generadoEl' => now(),
            ])->setPaper('a4', 'landscape')->download($nombreArchivo);
        }

        return Excel::download(new GenericReporteExport($columnas, $filas, $titulo), $nombreArchivo);
    }

    // ── REPORTE GENERAL: los 9 módulos en un solo archivo ─────────────────────
    private function descargarGeneral(?Entidad $entidad, string $formato)
    {
        $secciones = collect(array_keys(self::MODULOS))
            ->map(fn ($modulo) => $this->datosPara($modulo, $entidad))
            ->all();

        $nombreArchivo = 'reporte_general_'.now()->format('Y-m-d_His').($formato === 'pdf' ? '.pdf' : '.xlsx');

        if ($formato === 'pdf') {
            return Pdf::loadView('reportes.pdf_general', [
                'secciones' => $secciones,
                'generadoEl' => now(),
            ])->setPaper('a4', 'landscape')->download($nombreArchivo);
        }

        return Excel::download(new ReporteGeneralExport($secciones), $nombreArchivo);
    }

    // ── Construcción de datos por módulo, opcionalmente filtrada por entidad ──
    private function datosPara(string $modulo, ?Entidad $entidad): array
    {
        return match ($modulo) {
            'entidad' => $this->datosEntidad($entidad),
            'usuario' => $this->datosUsuario($entidad),
            'plan' => $this->datosPlan($entidad),
            'ods' => $this->datosOds($entidad),
            'opnd' => $this->datosOpnd($entidad),
            'oei' => $this->datosOei($entidad),
            'proyecto' => $this->datosProyecto($entidad),
            'meta' => $this->datosMeta($entidad),
            'indicador' => $this->datosIndicador($entidad),
        };
    }

    /** IDs de los usuarios de la entidad indicada, o null si no hay filtro (= todos). */
    private function userIds(?Entidad $entidad): ?array
    {
        if (! $entidad) {
            return null;
        }

        return User::where('entidad_id', $entidad->id)->pluck('id')->all();
    }

    private function estadoTexto($registro, bool $conBaja = true): string
    {
        if ($conBaja && method_exists($registro, 'trashed') && $registro->trashed()) {
            return 'Inhabilitado';
        }

        return $registro->estado ? 'Activo' : 'Inactivo';
    }

    private function datosEntidad(?Entidad $entidad): array
    {
        $entidades = Entidad::withTrashed()
            ->when($entidad, fn ($q) => $q->where('id', $entidad->id))
            ->orderBy('razon_social')->get();

        return [
            'titulo' => 'Entidades',
            'columnas' => ['RUC', 'Razón social', 'Tipo', 'Correo institucional', 'Estado'],
            'filas' => $entidades->map(fn ($e) => [$e->ruc, $e->razon_social, $e->tipo_entidad, $e->correo_institucional, $this->estadoTexto($e)])->all(),
        ];
    }

    private function datosUsuario(?Entidad $entidad): array
    {
        $usuarios = User::withTrashed()->with('rol', 'entidad')
            ->when($entidad, fn ($q) => $q->where('entidad_id', $entidad->id))
            ->orderBy('apellidos')->get();

        return [
            'titulo' => 'Usuarios',
            'columnas' => ['Nombre', 'Rol', 'Entidad', 'Email', 'Estado'],
            'filas' => $usuarios->map(fn ($u) => [
                $u->nombre_completo,
                ucfirst(str_replace('_', ' ', $u->rol->nombre_rol ?? '—')),
                $u->entidad->razon_social ?? '—',
                $u->email,
                $this->estadoTexto($u),
            ])->all(),
        ];
    }

    private function datosPlan(?Entidad $entidad): array
    {
        $planes = PlanInstitucional::withTrashed()->with('entidad')
            ->when($entidad, fn ($q) => $q->where('entidad_id', $entidad->id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Planes Institucionales',
            'columnas' => ['Nombre', 'Entidad', 'Período', 'Estado'],
            'filas' => $planes->map(fn ($p) => [$p->nombre, $p->entidad?->razon_social, "{$p->anio_inicio} — {$p->anio_fin}", $this->estadoTexto($p)])->all(),
        ];
    }

    private function datosOds(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $ods = Ods::with('metasSeleccionadas', 'user.entidad')
            ->when($userIds !== null, fn ($q) => $q->whereIn('user_id', $userIds))
            ->orderBy('numero')->get();

        return [
            'titulo' => 'ODS',
            'columnas' => ['Entidad', 'Número', 'Nombre', 'Metas', 'Estado'],
            'filas' => $ods->map(fn ($o) => [
                $o->user?->entidad?->razon_social,
                $o->numero,
                $o->nombre,
                $o->metasSeleccionadas->pluck('codigo')->implode(', ') ?: '—',
                $this->estadoTexto($o),
            ])->all(),
        ];
    }

    private function datosOpnd(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $opnds = Opnd::with('plan.entidad')
            ->when($userIds !== null, fn ($q) => $q->whereIn('user_id', $userIds))
            ->orderBy('numero')->get();

        return [
            'titulo' => 'OPND',
            'columnas' => ['Entidad', 'Eje', 'Número', 'Nombre', 'Plan', 'Estado'],
            'filas' => $opnds->map(fn ($o) => [$o->plan?->entidad?->razon_social, $o->eje, $o->numero, $o->nombre, $o->plan?->nombre, $this->estadoTexto($o)])->all(),
        ];
    }

    private function datosOei(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $oeis = Oei::with('opnd.plan.entidad')
            ->when($userIds !== null, fn ($q) => $q->whereIn('user_id', $userIds))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Objetivos Estratégicos Institucionales',
            'columnas' => ['Entidad', 'Nombre', 'OPND', 'Estado'],
            'filas' => $oeis->map(fn ($o) => [$o->opnd?->plan?->entidad?->razon_social, $o->nombre, $o->opnd?->nombre, $this->estadoTexto($o, conBaja: false)])->all(),
        ];
    }

    private function datosProyecto(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $proyectos = Proyecto::query()->with('oei.opnd.plan.entidad')
            ->when($userIds !== null, fn ($q) => $q->whereIn('user_id', $userIds))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Proyectos de Inversión',
            'columnas' => ['Entidad', 'CUP', 'Nombre', 'Tipo', 'Monto total', 'Estado'],
            'filas' => $proyectos->map(fn ($p) => [
                $p->oei?->opnd?->plan?->entidad?->razon_social,
                $p->cup,
                $p->nombre,
                $p->tipo_proyecto,
                number_format((float) $p->monto_total, 2),
                $this->estadoTexto($p),
            ])->all(),
        ];
    }

    private function datosMeta(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $metas = Meta::with('proyecto.oei.opnd.plan.entidad', 'indicador')
            ->when($userIds !== null, fn ($q) => $q->whereHas('proyecto', fn ($qq) => $qq->whereIn('user_id', $userIds)))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Metas',
            'columnas' => ['Entidad', 'Nombre', 'Proyecto', 'Línea base', 'Valor actual', 'Valor esperado'],
            'filas' => $metas->map(fn ($m) => [
                $m->proyecto?->oei?->opnd?->plan?->entidad?->razon_social,
                $m->nombre_meta,
                $m->proyecto?->nombre,
                $m->linea_base,
                $m->valor_actual,
                $m->valor_esperado,
            ])->all(),
        ];
    }

    private function datosIndicador(?Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);
        $indicadores = Indicador::with('meta.oei.opnd.plan.entidad')
            ->when($userIds !== null, fn ($q) => $q->whereHas('meta.oei', fn ($qq) => $qq->whereIn('user_id', $userIds)))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Indicadores',
            'columnas' => ['Entidad', 'Nombre', 'Meta', 'Tipo', 'Unidad de medida', 'Estado'],
            'filas' => $indicadores->map(fn ($i) => [
                $i->meta?->oei?->opnd?->plan?->entidad?->razon_social,
                $i->nombre_indicador,
                $i->meta?->nombre_meta,
                $i->tipo_indicador,
                $i->unidad_medida,
                $this->estadoTexto($i, conBaja: false),
            ])->all(),
        ];
    }
}
