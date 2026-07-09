<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\ProyectoRequest;
use App\Models\Oei;
use App\Models\Proyecto;
use App\Models\User;
use App\Services\Planificacion\ProyectoService;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    public function __construct(private readonly ProyectoService $proyectos) {}

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $proyectos = Proyecto::where('user_id', $user->id)
            ->with('oei.opnd.plan')
            ->orderByDesc('created_at')
            ->get();

        return view('planificacion.proyecto.index', compact('proyectos'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $oeis = Oei::where('user_id', $user->id)->with('opnd')->get();
        $tipos = Proyecto::tipos();

        return view('planificacion.proyecto.create', compact('oeis', 'tipos'));
    }

    public function store(ProyectoRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $proyecto = $this->proyectos->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', "Proyecto registrado con CUP: {$proyecto->cup}");
    }

    public function show(Proyecto $proyecto)
    {
        $this->authorize('view', $proyecto);
        $proyecto->load('oei.opnd.plan');

        return view('planificacion.proyecto.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        $this->authorize('update', $proyecto);
        /** @var User $user */
        $user = Auth::user();
        $oeis = Oei::where('user_id', $user->id)->with('opnd')->get();
        $tipos = Proyecto::tipos();

        return view('planificacion.proyecto.edit', compact('proyecto', 'oeis', 'tipos'));
    }

    public function update(ProyectoRequest $request, Proyecto $proyecto)
    {
        $this->proyectos->actualizar($proyecto, $request->validated());

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function inhabilitarForm(Proyecto $proyecto)
    {
        $this->authorize('delete', $proyecto);

        return view('planificacion.proyecto.inhabilitar', compact('proyecto'));
    }

    public function inhabilitar(Proyecto $proyecto)
    {
        $this->authorize('delete', $proyecto);
        $this->proyectos->inhabilitar($proyecto);

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', 'Proyecto inhabilitado correctamente.');
    }
}
