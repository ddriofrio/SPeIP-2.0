<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\MetaRequest;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\User;
use App\Services\Planificacion\MetaService;
use App\Support\Filters\MetaFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MetaController extends Controller
{
    public function __construct(private readonly MetaService $metas) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Meta::whereHas('proyecto', fn ($q) => $q->where('user_id', $user->id))
            ->with('proyecto', 'oei', 'indicador');

        MetaFilter::aplicar($query, $request);

        $metas = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $proyectos = Proyecto::where('user_id', $user->id)->get();

        return view('planificacion.meta.index', compact('metas', 'proyectos'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $proyectos = Proyecto::where('user_id', $user->id)->with('oei')->get();

        return view('planificacion.meta.create', compact('proyectos'));
    }

    public function store(MetaRequest $request)
    {
        $this->metas->crear($request->validated());

        return redirect()
            ->route('planificacion.meta.index')
            ->with('success', 'Meta registrada correctamente.');
    }

    public function show(Meta $meta)
    {
        $this->authorize('view', $meta);
        $meta->load('proyecto', 'oei', 'indicador');

        return view('planificacion.meta.show', compact('meta'));
    }

    public function edit(Meta $meta)
    {
        $this->authorize('update', $meta);

        return view('planificacion.meta.edit', compact('meta'));
    }

    public function update(MetaRequest $request, Meta $meta)
    {
        $this->metas->actualizar($meta, $request->validated());

        return redirect()
            ->route('planificacion.meta.index')
            ->with('success', 'Meta actualizada correctamente.');
    }

    // ── Actualización rápida del valor actual (seguimiento) ──────────────────
    public function actualizarValor(Request $request, Meta $meta)
    {
        $this->authorize('update', $meta);

        $request->validate(['valor_actual' => ['required', 'numeric']]);
        $this->metas->actualizarValor($meta, (float) $request->valor_actual);

        return redirect()
            ->route('planificacion.meta.show', $meta)
            ->with('success', 'Valor actual de la meta actualizado.');
    }

    public function destroy(Meta $meta)
    {
        $this->authorize('delete', $meta);
        $meta->delete();

        return redirect()
            ->route('planificacion.meta.index')
            ->with('success', 'Meta eliminada correctamente.');
    }
}
