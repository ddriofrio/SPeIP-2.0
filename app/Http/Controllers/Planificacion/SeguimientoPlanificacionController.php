<?php

namespace App\Http\Controllers\Planificacion;

use App\Enums\TipoModuloSeguimiento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\SeguimientoPlanificacionRequest;
use App\Models\Entidad;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use App\Services\Planificacion\SeguimientoPlanificacionService;
use App\Support\Filters\SeguimientoPlanificacionFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SeguimientoPlanificacionController extends Controller
{
    public function __construct(private readonly SeguimientoPlanificacionService $seguimientos) {}

    public function index(Request $request)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $this->authorize('viewAny', SeguimientoPlanificacion::class);

        $consulta = $this->consultaVisible($usuario);
        SeguimientoPlanificacionFilter::aplicar($consulta, $request, $usuario->esSuperAdmin());

        $seguimientos = $consulta
            ->with(['proyecto.user.entidad', 'proyecto.oei.opnd.plan.entidad', 'meta', 'indicador', 'usuario'])
            ->orderByDesc('fecha_seguimiento')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $proyectos = $this->proyectosVisibles($usuario);
        $entidades = $usuario->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('planificacion.seguimiento.index', compact('seguimientos', 'proyectos', 'entidades'));
    }

    public function create(Request $request)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $this->authorize('create', SeguimientoPlanificacion::class);

        $tipoModuloParam = $request->query('tipo_modulo');
        $tipoModulo = $tipoModuloParam !== null
            ? TipoModuloSeguimiento::tryFrom((string) $tipoModuloParam)
            : null;
        abort_if($tipoModuloParam !== null && $tipoModulo === null, 404);

        $proyectos = $this->proyectosVisibles($usuario);
        [$proyecto, $meta, $indicador] = $this->seleccionarObjetivo($request, $proyectos, $tipoModulo);
        $seguimiento = null;

        return view('planificacion.seguimiento.create', compact(
            'tipoModulo', 'proyectos', 'proyecto', 'meta', 'indicador', 'seguimiento'
        ));
    }

    public function store(SeguimientoPlanificacionRequest $request)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $seguimiento = $this->seguimientos->registrar($usuario, $request->validated());

        return redirect()
            ->route('planificacion.seguimiento.show', $seguimiento)
            ->with('success', 'Seguimiento registrado correctamente.');
    }

    public function show(SeguimientoPlanificacion $seguimiento)
    {
        $this->authorize('view', $seguimiento);
        $seguimiento->load(['proyecto.user.entidad', 'proyecto.oei.opnd.plan.entidad', 'meta', 'indicador', 'usuario']);

        return view('planificacion.seguimiento.show', compact('seguimiento'));
    }

    public function imagen(SeguimientoPlanificacion $seguimiento, int $indice)
    {
        $this->authorize('view', $seguimiento);
        $ruta = $seguimiento->imagenes[$indice] ?? null;

        abort_if($ruta === null || ! Storage::disk('local')->exists($ruta), 404);

        return response()->file(Storage::disk('local')->path($ruta));
    }

    public function edit(SeguimientoPlanificacion $seguimiento)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $this->authorize('update', $seguimiento);
        $seguimiento->load(['proyecto.metas.indicador', 'meta', 'indicador']);

        $proyectos = $this->proyectosVisibles($usuario);
        $proyecto = $seguimiento->proyecto;
        $meta = $seguimiento->meta;
        $indicador = $seguimiento->indicador;
        $tipoModulo = $seguimiento->tipo_modulo;

        return view('planificacion.seguimiento.create', compact(
            'tipoModulo', 'proyectos', 'proyecto', 'meta', 'indicador', 'seguimiento'
        ));
    }

    public function update(SeguimientoPlanificacionRequest $request, SeguimientoPlanificacion $seguimiento)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $this->authorize('update', $seguimiento);
        $seguimiento = $this->seguimientos->actualizar($usuario, $seguimiento, $request->validated());

        return redirect()
            ->route('planificacion.seguimiento.show', $seguimiento)
            ->with('success', 'Seguimiento actualizado correctamente.');
    }

    public function destroy(SeguimientoPlanificacion $seguimiento)
    {
        $this->authorize('delete', $seguimiento);
        $seguimiento->delete();

        return redirect()
            ->route('planificacion.seguimiento.index')
            ->with('success', 'Seguimiento eliminado correctamente.');
    }

    private function consultaVisible(User $usuario)
    {
        $consulta = SeguimientoPlanificacion::query();

        if ($usuario->esSuperAdmin()) {
            return $consulta;
        }

        if ($usuario->esOperativo()) {
            return $consulta->whereHas('proyecto', fn ($proyectos) => $proyectos->where('user_id', $usuario->id));
        }

        return $consulta->whereHas(
            'proyecto.oei.opnd.plan', fn ($planQuery) => $planQuery->where('entidad_id', $usuario->entidad_id)
        );
    }

    private function proyectosVisibles(User $usuario)
    {
        return Proyecto::query()
            ->with(['oei.opnd.plan', 'metas.indicador'])
            ->when($usuario->esOperativo(), fn ($query) => $query->where('user_id', $usuario->id))
            ->when(! $usuario->esSuperAdmin() && ! $usuario->esOperativo(), fn ($query) => $query->whereHas(
                'oei.opnd.plan', fn ($planQuery) => $planQuery->where('entidad_id', $usuario->entidad_id)
            ))
            ->orderBy('nombre')
            ->get();
    }

    private function seleccionarObjetivo(Request $request, $proyectos, ?TipoModuloSeguimiento $tipoModulo): array
    {
        $proyecto = null;
        $meta = null;
        $indicador = null;

        if ($request->filled('proyecto_id')) {
            $proyecto = $proyectos->firstWhere('id', $request->integer('proyecto_id'));
            abort_if($proyecto === null, 404);
        }

        if (in_array($tipoModulo, [TipoModuloSeguimiento::Meta, TipoModuloSeguimiento::Indicador], true)) {
            abort_if($proyecto === null || ! $request->filled('meta_id'), 404);
            $meta = $proyecto->metas->firstWhere('id', $request->integer('meta_id'));
            abort_if($meta === null, 404);
        }

        if ($tipoModulo === TipoModuloSeguimiento::Indicador) {
            abort_if(! $request->filled('indicador_id'), 404);
            $indicador = $meta->indicador;
            abort_if($indicador === null || $indicador->id !== $request->integer('indicador_id'), 404);
        }

        return [$proyecto, $meta, $indicador];
    }
}
