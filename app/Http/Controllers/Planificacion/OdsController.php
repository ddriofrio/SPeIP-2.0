<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\OdsRequest;
use App\Models\Ods;
use App\Models\User;
use App\Services\Planificacion\OdsService;
use App\Support\Catalogos\MetasOds;
use App\Support\Filters\OdsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OdsController extends Controller
{
    public function __construct(private readonly OdsService $odsService) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Ods::where('user_id', $user->id)->withCount('metasSeleccionadas');

        OdsFilter::aplicar($query, $request);

        $ods = $query->orderBy('numero')->paginate(15)->withQueryString();

        return view('planificacion.ods.index', compact('ods'));
    }

    public function create()
    {
        $catalogo = Ods::catalogo();
        $metasOds = MetasOds::todas();

        return view('planificacion.ods.create', compact('catalogo', 'metasOds'));
    }

    public function store(OdsRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $od = $this->odsService->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', "ODS {$od->numero}: {$od->nombre} registrado correctamente.");
    }

    public function show(Ods $od)
    {
        $this->authorize('view', $od);
        $od->load('metasSeleccionadas');

        return view('planificacion.ods.show', compact('od'));
    }

    public function edit(Ods $od)
    {
        $this->authorize('update', $od);
        $catalogo = Ods::catalogo();
        $metasOds = MetasOds::todas();
        $metasSeleccionadas = $od->metasSeleccionadas()->pluck('codigo')->all();

        return view('planificacion.ods.edit', compact('od', 'catalogo', 'metasOds', 'metasSeleccionadas'));
    }

    public function update(OdsRequest $request, Ods $od)
    {
        $this->odsService->actualizar($od, $request->validated());

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS actualizado correctamente.');
    }

    public function destroy(Ods $od)
    {
        $this->authorize('delete', $od);
        $od->delete();

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS eliminado correctamente.');
    }
}
