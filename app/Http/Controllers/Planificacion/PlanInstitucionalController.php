<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Models\PlanInstitucional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanInstitucionalController extends Controller
{
    // ── INDEX ─────────────────────────────────────────────────────────────────
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // Obtener entidad del usuario via pivot
        $entidad = $user->entidades()->first();

        $planes = PlanInstitucional::withTrashed()
            ->where('user_id', $user->id)
            ->when($entidad, fn ($q) => $q->where('entidad_id', $entidad->id))
            ->orderByDesc('created_at')
            ->get();

        return view('planificacion.plan.index', compact('planes'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────
    public function create()
    {
        return view('planificacion.plan.create');
    }

    // ── STORE ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'mision' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'anio_inicio' => ['required', 'integer', 'min:2000'],
            'anio_fin' => ['required', 'integer', 'min:2000'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $entidad = $user->entidades()->first();

        PlanInstitucional::create([
            'entidad_id' => $entidad->id,
            'user_id' => $user->id,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'mision' => $request->mision,
            'vision' => $request->vision,
            'anio_inicio' => $request->anio_inicio,
            'anio_fin' => $request->anio_fin,
            'estado' => true,
        ]);

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional registrado correctamente.');
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────
    public function show(PlanInstitucional $plan)
    {
        return view('planificacion.plan.show', compact('plan'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────
    public function edit(PlanInstitucional $plan)
    {
        $this->autorizar($plan);

        return view('planificacion.plan.edit', compact('plan'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────
    public function update(Request $request, PlanInstitucional $plan)
    {
        $this->autorizar($plan);

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'mision' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'anio_inicio' => ['required', 'integer', 'min:2000'],
            'anio_fin' => ['required', 'integer', 'min:2000'],
        ]);

        $plan->update($request->only('nombre', 'descripcion', 'mision', 'vision', 'anio_inicio', 'anio_fin'));

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional actualizado correctamente.');
    }

    // ── INHABILITAR ───────────────────────────────────────────────────────────
    public function inhabilitarForm(PlanInstitucional $plan)
    {
        $this->autorizar($plan);

        return view('planificacion.plan.inhabilitar', compact('plan'));
    }

    public function inhabilitar(Request $request, PlanInstitucional $plan)
    {
        $this->autorizar($plan);
        $plan->update(['estado' => false]);
        $plan->delete();

        return redirect()
            ->route('planificacion.plan.index')
            ->with('success', 'Plan institucional inhabilitado.');
    }

    // ── HELPER ────────────────────────────────────────────────────────────────
    private function autorizar(PlanInstitucional $plan): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        abort_unless($user && $plan->user_id === $user->id, 403, 'No puede modificar este plan.');
    }
}
