<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\Oei;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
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

    public function store(Request $request)
    {
        $request->validate([
            'oei_id' => ['required', 'exists:oeis,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'tipo_proyecto' => ['required', 'in:PIP,PDS,PMI,APP'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'monto_total' => ['required', 'numeric', 'min:0'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $entidad = Entidad::find($user->entidad_id);
        $cup = Proyecto::generarCup($entidad?->id);

        Proyecto::create([
            'oei_id' => $request->oei_id,
            'user_id' => $user->id,
            'cup' => $cup,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'tipo_proyecto' => $request->tipo_proyecto,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'monto_total' => $request->monto_total,
            'estado' => true,
        ]);

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', "Proyecto registrado con CUP: {$cup}");
    }

    public function show(Proyecto $proyecto)
    {
        $this->autorizar($proyecto);
        $proyecto->load('oei.opnd.plan');

        return view('planificacion.proyecto.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        $this->autorizar($proyecto);
        /** @var User $user */
        $user = Auth::user();
        $oeis = Oei::where('user_id', $user->id)->with('opnd')->get();
        $tipos = Proyecto::tipos();

        return view('planificacion.proyecto.edit', compact('proyecto', 'oeis', 'tipos'));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $this->autorizar($proyecto);

        $request->validate([
            'oei_id' => ['required', 'exists:oeis,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'tipo_proyecto' => ['required', 'in:PIP,PDS,PMI,APP'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'monto_total' => ['required', 'numeric', 'min:0'],
        ]);

        $proyecto->update($request->only(
            'oei_id', 'nombre', 'descripcion',
            'tipo_proyecto', 'fecha_inicio', 'fecha_fin', 'monto_total'
        ));

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function inhabilitarForm(Proyecto $proyecto)
    {
        $this->autorizar($proyecto);

        return view('planificacion.proyecto.inhabilitar', compact('proyecto'));
    }

    public function inhabilitar(Proyecto $proyecto)
    {
        $this->autorizar($proyecto);
        $proyecto->update(['estado' => false]);
        $proyecto->delete();

        return redirect()
            ->route('planificacion.proyecto.index')
            ->with('success', 'Proyecto inhabilitado correctamente.');
    }

    private function autorizar(Proyecto $proyecto): void
    {
        abort_unless($proyecto->user_id === Auth::id(), 403, 'No puede modificar este proyecto.');
    }
}
