<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\PlanInstitucionalRequest;
use App\Models\Ods;
use App\Models\PlanInstitucional;
use App\Models\User;
use App\Services\Planificacion\PlanInstitucionalService;
use App\Support\Filters\PlanInstitucionalFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanInstitucionalController extends Controller
{
    public function __construct(private readonly PlanInstitucionalService $planes) {}

    // ── INDEX ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Obtener entidad del usuario via pivot
        $entidad = $user->entidades()->first();

        $query = PlanInstitucional::withTrashed()
            ->where('user_id', $user->id)
            ->when($entidad, fn ($q) => $q->where('entidad_id', $entidad->id));

        PlanInstitucionalFilter::aplicar($query, $request);

        $planes = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('planificacion.plan.index', compact('planes'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $misOds = Ods::where('user_id', $user->id)->where('estado', true)->orderBy('numero')->get();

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
        $misOds = Ods::where('user_id', $user->id)->where('estado', true)->orderBy('numero')->get();
        $odsSeleccionados = $plan->ods()->pluck('ods_entidad.id')->all();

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
}
