<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\PlanInstitucionalRequest;
use App\Models\Entidad;
use App\Models\Ods;
use App\Models\PlanInstitucional;
use App\Models\User;
use App\Services\Planificacion\PlanificacionVisibilityService;
use App\Services\Planificacion\PlanInstitucionalService;
use App\Support\Filters\PlanInstitucionalFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanInstitucionalController extends Controller
{
    public function __construct(
        private readonly PlanInstitucionalService $planes,
        private readonly PlanificacionVisibilityService $visibilidad,
    ) {}

    // ── INDEX ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = $this->visibilidad->filtrar(
            PlanInstitucional::withTrashed(), $user, $request, entidadDirecta: true,
        );

        PlanInstitucionalFilter::aplicar($query, $request);

        $planes = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $entidades = $user->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('planificacion.plan.index', compact('planes', 'entidades'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $misOds = $this->odsDisponiblesParaPlan($user);

        return view('planificacion.plan.create', compact('misOds'));
    }

    // ── STORE ─────────────────────────────────────────────────────────────────
    public function store(PlanInstitucionalRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $this->planes->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional registrado correctamente.');
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────
    public function show(PlanInstitucional $plan)
    {
        $this->authorize('view', $plan);

        $plan->load('opnds', 'ods');

        return view('planificacion.plan.show', compact('plan'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────
    public function edit(PlanInstitucional $plan)
    {
        $this->authorize('update', $plan);

        /** @var User $user */
        $user = Auth::user();
        $odsSeleccionados = $plan->ods()->withTrashed()->pluck('ods_entidad.id')->all();
        $misOds = $this->odsDisponiblesParaPlan($user, $odsSeleccionados);

        return view('planificacion.plan.edit', compact('plan', 'misOds', 'odsSeleccionados'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────
    public function update(PlanInstitucionalRequest $request, PlanInstitucional $plan)
    {
        $this->planes->actualizar($plan, $request->validated());

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional actualizado correctamente.');
    }

    // ── INHABILITAR ───────────────────────────────────────────────────────────
    public function inhabilitarForm(PlanInstitucional $plan)
    {
        $this->authorize('delete', $plan);

        return view('planificacion.plan.inhabilitar', compact('plan'));
    }

    public function inhabilitar(PlanInstitucional $plan)
    {
        $this->authorize('delete', $plan);
        $this->planes->inhabilitar($plan);

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional inhabilitado.');
    }

    /**
     * ODS vigentes de la entidad, más las selecciones históricas del plan editado.
     * Las históricas se muestran para conservar la relación ya registrada.
     */
    private function odsDisponiblesParaPlan(User $user, array $odsSeleccionados = [])
    {
        return Ods::withTrashed()
            ->where(function ($query) use ($user, $odsSeleccionados) {
                $query->where(function ($vigentes) use ($user) {
                    $vigentes
                        ->where('ods_entidad.user_id', $user->id)
                        ->whereNull('ods_entidad.deleted_at')
                        ->where('ods_entidad.estado', true)
                        ->whereHas('catalogoOds', fn ($catalogo) => $catalogo
                            ->where('estado', true)
                            ->whereHas('agenda', fn ($agenda) => $agenda->where('estado', true)));
                });

                if ($odsSeleccionados !== []) {
                    $query->orWhereIn('ods_entidad.id', $odsSeleccionados);
                }
            })
            ->with('catalogoOds.agenda')
            ->orderBy('numero')
            ->orderBy('id')
            ->get();
    }
}
