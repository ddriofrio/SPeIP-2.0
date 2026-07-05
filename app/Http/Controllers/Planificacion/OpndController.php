<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpndController extends Controller
{
    // ── INDEX ─────────────────────────────────────────────────────────────────
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $opnds = Opnd::where('user_id', $user->id)
            ->with('plan')
            ->orderBy('numero')
            ->get();

        return view('planificacion.opnd.index', compact('opnds'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $planes = PlanInstitucional::where('user_id', $user->id)->where('estado', true)->get();
        $ejes = Opnd::ejes();

        return view('planificacion.opnd.create', compact('planes', 'ejes'));
    }

    // ── STORE ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'plan_id' => ['required', 'exists:planes_institucionales,id'],
            'eje' => ['required', 'string'],
            'numero' => ['required', 'integer'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        Opnd::create([
            'plan_id' => $request->plan_id,
            'user_id' => $user->id,
            'eje' => $request->eje,
            'numero' => $request->numero,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => true,
        ]);

        return redirect()
            ->route('planificacion.opnd.index')
            ->with('success', 'Objetivo del Plan Nacional registrado correctamente.');
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────
    public function show(Opnd $opnd)
    {
        $this->autorizar($opnd);
        $opnd->load('plan', 'proyectos');

        return view('planificacion.opnd.show', compact('opnd'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────
    public function edit(Opnd $opnd)
    {
        $this->autorizar($opnd);
        /** @var User $user */
        $user = Auth::user();
        $planes = PlanInstitucional::where('user_id', $user->id)->where('estado', true)->get();
        $ejes = Opnd::ejes();

        return view('planificacion.opnd.edit', compact('opnd', 'planes', 'ejes'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────
    public function update(Request $request, Opnd $opnd)
    {
        $this->autorizar($opnd);

        $request->validate([
            'plan_id' => ['required', 'exists:planes_institucionales,id'],
            'eje' => ['required', 'string'],
            'numero' => ['required', 'integer'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $opnd->update($request->only('plan_id', 'eje', 'numero', 'nombre', 'descripcion'));

        return redirect()
            ->route('planificacion.opnd.index')
            ->with('success', 'Objetivo actualizado correctamente.');
    }

    // ── DESTROY ───────────────────────────────────────────────────────────────
    public function destroy(Opnd $opnd)
    {
        $this->autorizar($opnd);
        $opnd->delete();

        return redirect()
            ->route('planificacion.opnd.index')
            ->with('success', 'Objetivo eliminado correctamente.');
    }

    // ── API: objetivos por eje ────────────────────────────────────────────────
    public function porEje(string $eje)
    {
        $objetivos = Opnd::objetivosPorEje()[$eje] ?? [];

        return response()->json(array_values($objetivos));
    }

    // ── HELPER ────────────────────────────────────────────────────────────────
    private function autorizar(Opnd $opnd): void
    {
        abort_unless($opnd->user_id === Auth::id(), 403, 'No puede modificar este objetivo.');
    }
}
