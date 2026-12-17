<?php

namespace App\Http\Controllers\Admin;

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
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Reportes del Administrador: la misma idea que los Reportes del
 * Operativo (elegir módulo, descargar PDF/Excel al vuelo), pero
 * escalados a TODA la entidad — incluye lo de todos los usuarios
 * Operativo de la entidad, no solo de uno — más un módulo extra de
 * "Usuarios de la entidad".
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
        'usuarios' => 'Usuarios de la entidad',
    ];

    // ── PANTALLA ÚNICA ────────────────────────────────────────────────────────
    public function index()
    {
        $entidad = $this->entidadAutenticada();

        return view('reportes.index', [
            'modulos' => self::MODULOS,
            'descargaUrl' => route('admin.reportes.descargar'),
            'tituloAlcance' => 'Información de tu entidad',
            'entidadNombre' => $entidad->razon_social,
            'mostrarFiltroEntidad' => false,
            'mostrarFiltroRegistro' => true,
            'entidades' => [],
            'registrosPorModulo' => $this->registrosPorModulo($entidad),
        ]);
    }

    private function entidadAutenticada(): Entidad
    {
        /** @var User $auth */
        $auth = Auth::user();

        return Entidad::findOrFail($auth->entidad_id);
    }

    /** IDs de todos los usuarios (de cualquier rol) de la entidad. */
    private function userIds(Entidad $entidad): array
    {
        return User::where('entidad_id', $entidad->id)->pluck('id')->all();
    }

    // ── Registros existentes por módulo, para el selector "Registro específico" ─
    private function registrosPorModulo(Entidad $entidad): array
    {
        $userIds = $this->userIds($entidad);

        return [
            'plan' => PlanInstitucional::where('entidad_id', $entidad->id)->orderBy('nombre')->get()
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
            'usuarios' => User::where('entidad_id', $entidad->id)->orderBy('apellidos')->get()
                ->map(fn ($u) => ['id' => $u->id, 'label' => $u->nombre_completo]),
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

        $entidad = $this->entidadAutenticada();

        if ($request->modulo === 'general') {
            return $this->descargarGeneral($entidad, $request->formato);
        }

        ['titulo' => $titulo, 'columnas' => $columnas, 'filas' => $filas] = $this->datosPara($request->modulo, $entidad, $request);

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
    private function descargarGeneral(Entidad $entidad, string $formato)
    {
        $peticionVacia = new Request;
        $secciones = collect(array_keys(self::MODULOS))
            ->map(fn ($modulo) => $this->datosPara($modulo, $entidad, $peticionVacia))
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

    // ── Construcción de datos por módulo (mismo scope que cada index() real, pero por entidad) ─
    private function datosPara(string $modulo, Entidad $entidad, Request $request): array
    {
        $userIds = $this->userIds($entidad);

        return match ($modulo) {
            'plan' => $this->datosPlan($entidad, $request),
            'ods' => $this->datosOds($userIds, $request),
            'opnd' => $this->datosOpnd($userIds, $request),
            'oei' => $this->datosOei($userIds, $request),
            'proyecto' => $this->datosProyecto($userIds, $request),
            'meta' => $this->datosMeta($userIds, $request),
            'indicador' => $this->datosIndicador($userIds, $request),
            'usuarios' => $this->datosUsuarios($entidad, $request),
        };
    }

    private function estadoTexto($registro, bool $conBaja = true): string
    {
        if ($conBaja && method_exists($registro, 'trashed') && $registro->trashed()) {
            return 'Inhabilitado';
        }

        return $registro->estado ? 'Activo' : 'Inactivo';
    }

    private function datosPlan(Entidad $entidad, Request $request): array
    {
        $planes = PlanInstitucional::withTrashed()
            ->where('entidad_id', $entidad->id)
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Planes Institucionales',
            'columnas' => ['Nombre', 'Período', 'Estado'],
            'filas' => $planes->map(fn ($p) => [$p->nombre, "{$p->anio_inicio} — {$p->anio_fin}", $this->estadoTexto($p)])->all(),
        ];
    }

    private function datosOds(array $userIds, Request $request): array
    {
        $ods = Ods::whereIn('user_id', $userIds)->with('metasSeleccionadas')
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

    private function datosOpnd(array $userIds, Request $request): array
    {
        $opnds = Opnd::whereIn('user_id', $userIds)->with('plan')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderBy('numero')->get();

        return [
            'titulo' => 'OPND',
            'columnas' => ['Eje', 'Número', 'Nombre', 'Plan', 'Estado'],
            'filas' => $opnds->map(fn ($o) => [$o->eje, $o->numero, $o->nombre, $o->plan?->nombre, $this->estadoTexto($o)])->all(),
        ];
    }

    private function datosOei(array $userIds, Request $request): array
    {
        $oeis = Oei::whereIn('user_id', $userIds)->with('opnd')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Objetivos Estratégicos Institucionales',
            'columnas' => ['Nombre', 'OPND', 'Estado'],
            'filas' => $oeis->map(fn ($o) => [$o->nombre, $o->opnd?->nombre, $this->estadoTexto($o, conBaja: false)])->all(),
        ];
    }

    private function datosProyecto(array $userIds, Request $request): array
    {
        $proyectos = Proyecto::query()->whereIn('user_id', $userIds)->with('oei')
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

    private function datosMeta(array $userIds, Request $request): array
    {
        $metas = Meta::whereHas('proyecto', fn ($q) => $q->whereIn('user_id', $userIds))->with('proyecto', 'indicador')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Metas',
            'columnas' => ['Nombre', 'Proyecto', 'Línea base', 'Valor actual', 'Valor esperado'],
            'filas' => $metas->map(fn ($m) => [$m->nombre_meta, $m->proyecto?->nombre, $m->linea_base, $m->valor_actual, $m->valor_esperado])->all(),
        ];
    }

    private function datosIndicador(array $userIds, Request $request): array
    {
        $indicadores = Indicador::whereHas('meta.oei', fn ($q) => $q->whereIn('user_id', $userIds))->with('meta')
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderByDesc('created_at')->get();

        return [
            'titulo' => 'Indicadores',
            'columnas' => ['Nombre', 'Meta', 'Tipo', 'Unidad de medida', 'Estado'],
            'filas' => $indicadores->map(fn ($i) => [$i->nombre_indicador, $i->meta?->nombre_meta, $i->tipo_indicador, $i->unidad_medida, $this->estadoTexto($i, conBaja: false)])->all(),
        ];
    }

    private function datosUsuarios(Entidad $entidad, Request $request): array
    {
        $usuarios = User::withTrashed()->with('rol')
            ->where('entidad_id', $entidad->id)
            ->when($request->filled('registro_id'), fn ($q) => $q->where('id', $request->registro_id))
            ->orderBy('apellidos')->get();

        return [
            'titulo' => 'Usuarios de la Entidad',
            'columnas' => ['Nombre', 'Rol', 'Email', 'Estado'],
            'filas' => $usuarios->map(fn ($u) => [
                $u->nombre_completo,
                ucfirst(str_replace('_', ' ', $u->rol->nombre_rol ?? '—')),
                $u->email,
                $this->estadoTexto($u),
            ])->all(),
        ];
    }
}
