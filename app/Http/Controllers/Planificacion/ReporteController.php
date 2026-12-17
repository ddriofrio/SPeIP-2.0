<?php

namespace App\Http\Controllers\Planificacion;

use App\Exports\GenericReporteExport;
use App\Exports\ReporteGeneralExport;
use App\Http\Controllers\Controller;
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
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Módulo de Reportes (v2, simple): no tiene tabla ni historial propios.
 * Una sola pantalla: eliges módulo (+ opcionalmente un registro puntual) y
 * descargas PDF/Excel armado al vuelo, reutilizando el mismo scope por
 * usuario/entidad que ya usa cada módulo en su propio index().
 */
class ReporteController extends Controller
{
    public const MODULOS = [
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
        /** @var User $user */
        $user = Auth::user();

        $esRevisorOAuditor = $user->esRevisorInstitucional() || $user->esAuditorInterno();

        return view('reportes.index', [
            'modulos' => self::MODULOS,
            'descargaUrl' => route('planificacion.reportes.descargar'),
            'tituloAlcance' => $esRevisorOAuditor ? 'Información de tu entidad' : 'Tu planificación',
            'entidadNombre' => $user->entidad?->razon_social,
            'mostrarFiltroEntidad' => false,
            'mostrarFiltroRegistro' => true,
            'entidades' => [],
            'registrosPorModulo' => $this->registrosPorModulo($user),
        ]);
    }

    /** El operativo consulta sus registros; revisor y auditor, los de su entidad. */
    private function userIdsParaReporte(User $user): array
    {
        if ($user->esRevisorInstitucional() || $user->esAuditorInterno()) {
            if ($user->entidad_id === null) {
                return [];
            }

            return User::where('entidad_id', $user->entidad_id)->pluck('id')->all();
        }

        return [$user->id];
    }

    // ── Registros existentes por módulo, para el selector "Registro específico" ─
    private function registrosPorModulo(User $user): array
    {
        $userIds = $this->userIdsParaReporte($user);

        return [
            'plan' => PlanInstitucional::whereIn('user_id', $userIds)->orderBy('nombre')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->nombre.' ('.$r->anio_inicio.'—'.$r->anio_fin.')']),
            'ods' => Ods::whereIn('user_id', $userIds)->orderBy('numero')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->numero.' — '.$r->nombre]),
            'opnd' => Opnd::whereIn('user_id', $userIds)->orderBy('numero')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->numero.' — '.$r->nombre]),
            'oei' => Oei::whereIn('user_id', $userIds)->orderBy('nombre')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->nombre]),
            'proyecto' => Proyecto::whereIn('user_id', $userIds)->orderBy('nombre')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->cup.' — '.$r->nombre]),
            'meta' => Meta::whereHas('proyecto', fn ($q) => $q->whereIn('user_id', $userIds))->orderBy('nombre_meta')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->nombre_meta]),
            'indicador' => Indicador::whereHas('meta.oei', fn ($q) => $q->whereIn('user_id', $userIds))->orderBy('nombre_indicador')->get()
                ->map(fn ($r) => ['id' => $r->id, 'label' => $r->nombre_indicador]),
        ];
    }

    // ── DESCARGAR (arma el PDF/Excel al vuelo, con datos actuales) ──────────
    public function descargar(Request $request)
    {
        $request->validate([
            'modulo' => ['required', 'in:general,'.implode(',', array_keys(self::MODULOS))],
            'formato' => ['required', 'in:pdf,excel'],
            'registro_id' => ['nullable', 'integer'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($request->modulo === 'general') {
            return $this->descargarGeneral($user, $request->formato);
        }

        ['titulo' => $titulo, 'columnas' => $columnas, 'filas' => $filas] = $this->datosPara($request->modulo, $user, $request);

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

    // ── REPORTE GENERAL: todos los módulos en un solo archivo ────────────────
    private function descargarGeneral(User $user, string $formato)
    {
        // Sin registro_id: el reporte general siempre incluye todo cada módulo.
        $peticionVacia = new Request;
        $secciones = collect(array_keys(self::MODULOS))
            ->map(fn ($modulo) => $this->datosPara($modulo, $user, $peticionVacia))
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

    // ── Construcción de datos por módulo (mismo scope que cada index() real) ─
    private function datosPara(string $modulo, User $user, Request $request): array
    {
        return match ($modulo) {
            'plan' => $this->datosPlan($user, $request),
            'ods' => $this->datosOds($user, $request),
            'opnd' => $this->datosOpnd($user, $request),
            'oei' => $this->datosOei($user, $request),
            'proyecto' => $this->datosProyecto($user, $request),
            'meta' => $this->datosMeta($user, $request),
            'indicador' => $this->datosIndicador($user, $request),
        };
    }

    private function estadoTexto($registro, bool $conBaja = true): string
    {
        if ($conBaja && method_exists($registro, 'trashed') && $registro->trashed()) {
            return 'Inhabilitado';
        }

        return $registro->estado ? 'Activo' : 'Inactivo';
    }

    private function datosPlan(User $user, Request $request): array
    {
        $planes = PlanInstitucional::withTrashed()
            ->whereIn('user_id', $this->userIdsParaReporte($user))
            ->when($user->entidad_id !== null, fn ($query) => $query->where('entidad_id', $user->entidad_id))
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Planes Institucionales',
            'columnas' => ['Nombre', 'Período', 'Estado'],
            'filas' => $planes->map(fn ($p) => [$p->nombre, "{$p->anio_inicio} — {$p->anio_fin}", $this->estadoTexto($p)])->all(),
        ];
    }

    private function datosOds(User $user, Request $request): array
    {
        $ods = Ods::whereIn('user_id', $this->userIdsParaReporte($user))->with('metasSeleccionadas')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderBy('numero')->get();

        return [
            'titulo' => 'ODS',
            'columnas' => ['Número', 'Nombre', 'Metas', 'Estado'],
            'filas' => $ods->map(fn ($o) => [
                $o->numero,
                $o->nombre,
                $o->metasSeleccionadas->pluck('codigo')->implode(', ') ?: '—',
                $this->estadoTexto($o),
            ])->all(),
        ];
    }

    private function datosOpnd(User $user, Request $request): array
    {
        $opnds = Opnd::whereIn('user_id', $this->userIdsParaReporte($user))->with('plan')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderBy('numero')->get();

        return [
            'titulo' => 'OPND',
            'columnas' => ['Eje', 'Número', 'Nombre', 'Plan', 'Estado'],
            'filas' => $opnds->map(fn ($o) => [$o->eje, $o->numero, $o->nombre, $o->plan?->nombre, $this->estadoTexto($o)])->all(),
        ];
    }

    private function datosOei(User $user, Request $request): array
    {
        $oeis = Oei::whereIn('user_id', $this->userIdsParaReporte($user))->with('opnd')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Objetivos Estratégicos Institucionales',
            'columnas' => ['Nombre', 'OPND', 'Estado'],
            'filas' => $oeis->map(fn ($o) => [$o->nombre, $o->opnd?->nombre, $this->estadoTexto($o, conBaja: false)])->all(),
        ];
    }

    private function datosProyecto(User $user, Request $request): array
    {
        $proyectos = Proyecto::query()->whereIn('user_id', $this->userIdsParaReporte($user))->with('oei')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Proyectos de Inversión',
            'columnas' => ['CUP', 'Nombre', 'Tipo', 'Monto total', 'Estado'],
            'filas' => $proyectos->map(fn ($p) => [
                $p->cup,
                $p->nombre,
                $p->tipo_proyecto,
                number_format((float) $p->monto_total, 2),
                $this->estadoTexto($p),
            ])->all(),
        ];
    }

    private function datosMeta(User $user, Request $request): array
    {
        $metas = Meta::whereHas('proyecto', fn ($q) => $q->whereIn('user_id', $this->userIdsParaReporte($user)))->with('proyecto', 'indicador')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Metas',
            'columnas' => ['Nombre', 'Proyecto', 'Línea base', 'Valor actual', 'Valor esperado'],
            'filas' => $metas->map(fn ($m) => [$m->nombre_meta, $m->proyecto?->nombre, $m->linea_base, $m->valor_actual, $m->valor_esperado])->all(),
        ];
    }

    private function datosIndicador(User $user, Request $request): array
    {
        $indicadores = Indicador::whereHas('meta.oei', fn ($q) => $q->whereIn('user_id', $this->userIdsParaReporte($user)))->with('meta')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Indicadores',
            'columnas' => ['Nombre', 'Meta', 'Tipo', 'Unidad de medida', 'Estado'],
            'filas' => $indicadores->map(fn ($i) => [$i->nombre_indicador, $i->meta?->nombre_meta, $i->tipo_indicador, $i->unidad_medida, $this->estadoTexto($i, conBaja: false)])->all(),
        ];
    }
}
