<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\OeiRequest;
use App\Models\Entidad;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\User;
use App\Services\Planificacion\OeiService;
use App\Services\Planificacion\PlanificacionVisibilityService;
use App\Support\Filters\OeiFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OeiController extends Controller
{
    public function __construct(
        private readonly OeiService $oeis,
        private readonly PlanificacionVisibilityService $visibilidad,
    ) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = $this->visibilidad->filtrar(Oei::with(['opnd.plan']), $user, $request, 'opnd.plan');

        OeiFilter::aplicar($query, $request);

        $oeis = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $entidades = $user->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('planificacion.oei.index', compact('oeis', 'entidades'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $opnds = Opnd::where('user_id', $user->id)->with('plan')->get();

        return view('planificacion.oei.create', compact('opnds'));
    }

    public function store(OeiRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $this->oeis->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'Objetivo Estratégico Institucional registrado correctamente.');
    }

    public function show(Oei $oei)
    {
        $this->authorize('view', $oei);
        $oei->load('opnd.plan', 'proyectos');

        return view('planificacion.oei.show', compact('oei'));
    }

    public function edit(Oei $oei)
    {
        $this->authorize('update', $oei);
        /** @var User $user */
        $user = Auth::user();
        $opnds = Opnd::where('user_id', $user->id)->with('plan')->get();

        return view('planificacion.oei.edit', compact('oei', 'opnds'));
    }

    public function update(OeiRequest $request, Oei $oei)
    {
        $this->oeis->actualizar($oei, $request->validated());

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'OEI actualizado correctamente.');
    }

    public function destroy(Oei $oei)
    {
        $this->authorize('delete', $oei);
        $oei->delete();

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'OEI eliminado correctamente.');
    }
}
