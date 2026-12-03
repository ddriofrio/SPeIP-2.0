<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\IndicadorRequest;
use App\Models\Indicador;
use App\Models\Entidad;
use App\Models\Meta;
use App\Models\User;
use App\Services\Planificacion\IndicadorService;
use App\Services\Planificacion\PlanificacionVisibilityService;
use App\Support\Filters\IndicadorFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndicadorController extends Controller
{
    public function __construct(
        private readonly IndicadorService $indicadores,
        private readonly PlanificacionVisibilityService $visibilidad,
    ) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = $this->visibilidad->filtrar(
            Indicador::with('meta.proyecto.oei.opnd.plan'), $user, $request,
            'meta.proyecto.oei.opnd.plan', 'meta.oei',
        );

        IndicadorFilter::aplicar($query, $request);

        $indicadores = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $tipos = Indicador::tipos();
        $entidades = $user->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('planificacion.indicador.index', compact('indicadores', 'tipos', 'entidades'));
    }

    public function create(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Solo metas del usuario que todavía no tienen un indicador (relación 1 a 1).
        $metas = Meta::whereHas('oei', fn ($q) => $q->where('user_id', $user->id))
            ->whereDoesntHave('indicador')
            ->with('oei')
            ->get();
        $tipos = Indicador::tipos();
        $metaSeleccionada = $request->integer('meta_id');

        return view('planificacion.indicador.create', compact('metas', 'tipos', 'metaSeleccionada'));
    }

    public function store(IndicadorRequest $request)
    {
        $this->indicadores->crear($request->validated());

        return redirect()
            ->route('planificacion.indicador.index')
            ->with('success', 'Indicador registrado correctamente.');
    }

    public function show(Indicador $indicador)
    {
        $this->authorize('view', $indicador);
        $indicador->load('meta.oei');

        return view('planificacion.indicador.show', compact('indicador'));
    }

    public function edit(Indicador $indicador)
    {
        $this->authorize('update', $indicador);
        $tipos = Indicador::tipos();
        $indicador->load('meta.oei');

        return view('planificacion.indicador.edit', compact('indicador', 'tipos'));
    }

    public function update(IndicadorRequest $request, Indicador $indicador)
    {
        $this->indicadores->actualizar($indicador, $request->validated());

        return redirect()
            ->route('planificacion.indicador.index')
            ->with('success', 'Indicador actualizado correctamente.');
    }

    public function destroy(Indicador $indicador)
    {
        $this->authorize('delete', $indicador);
        $indicador->delete();

        return redirect()
            ->route('planificacion.indicador.index')
            ->with('success', 'Indicador eliminado correctamente.');
    }
}
