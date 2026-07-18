<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\OpndRequest;
use App\Models\Ods;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\User;
use App\Services\Planificacion\OpndService;
use App\Support\Filters\OpndFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpndController extends Controller
{
    public function __construct(private readonly OpndService $opnds) {}

    // ── INDEX ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Opnd::where('user_id', $user->id)->with('plan');

        OpndFilter::aplicar($query, $request);

        $opnds = $query->orderBy('numero')->paginate(15)->withQueryString();
        $ejes = Opnd::ejes();

        return view('planificacion.opnd.index', compact('opnds', 'ejes'));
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
    public function store(OpndRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $this->opnds->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.opnd.index')
            ->with('success', 'Objetivo del Plan Nacional registrado correctamente.');
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────
    public function show(Opnd $opnd)
    {
        $this->authorize('view', $opnd);
        $opnd->load('plan', 'oeis');

        /** @var User $user */
        $user = Auth::user();
        $numerosOds = array_column($opnd->odsDelCatalogo(), 'numero');
        $odsRegistrados = Ods::where('user_id', $user->id)
            ->whereIn('numero', $numerosOds)
            ->get()
            ->keyBy('numero');

        return view('planificacion.opnd.show', compact('opnd', 'odsRegistrados'));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────
    public function edit(Opnd $opnd)
    {
        $this->authorize('update', $opnd);
        /** @var User $user */
        $user = Auth::user();
        $planes = PlanInstitucional::where('user_id', $user->id)->where('estado', true)->get();
        $ejes = Opnd::ejes();

        return view('planificacion.opnd.edit', compact('opnd', 'planes', 'ejes'));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────
    public function update(OpndRequest $request, Opnd $opnd)
    {
        $this->opnds->actualizar($opnd, $request->validated());

        return redirect()
            ->route('planificacion.opnd.index')
            ->with('success', 'Objetivo actualizado correctamente.');
    }

    // ── DESTROY ───────────────────────────────────────────────────────────────
    public function destroy(Opnd $opnd)
    {
        $this->authorize('delete', $opnd);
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
}
