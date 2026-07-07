<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OeiController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $oeis = Oei::where('user_id', $user->id)
            ->with(['opnd.plan'])
            ->orderByDesc('created_at')
            ->get();

        return view('planificacion.oei.index', compact('oeis'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $opnds = Opnd::where('user_id', $user->id)->with('plan')->get();

        return view('planificacion.oei.create', compact('opnds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opnd_id' => ['required', 'exists:opnds,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        Oei::create([
            'opnd_id' => $request->opnd_id,
            'user_id' => $user->id,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => true,
        ]);

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'Objetivo Estratégico Institucional registrado correctamente.');
    }

    public function show(Oei $oei)
    {
        $this->autorizar($oei);
        $oei->load('opnd.plan', 'proyectos');

        return view('planificacion.oei.show', compact('oei'));
    }

    public function edit(Oei $oei)
    {
        $this->autorizar($oei);
        /** @var User $user */
        $user = Auth::user();
        $opnds = Opnd::where('user_id', $user->id)->with('plan')->get();

        return view('planificacion.oei.edit', compact('oei', 'opnds'));
    }

    public function update(Request $request, Oei $oei)
    {
        $this->autorizar($oei);

        $request->validate([
            'opnd_id' => ['required', 'exists:opnds,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $oei->update($request->only('opnd_id', 'nombre', 'descripcion'));

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'OEI actualizado correctamente.');
    }

    public function destroy(Oei $oei)
    {
        $this->autorizar($oei);
        $oei->delete();

        return redirect()
            ->route('planificacion.oei.index')
            ->with('success', 'OEI eliminado correctamente.');
    }

    private function autorizar(Oei $oei): void
    {
        abort_unless($oei->user_id === Auth::id(), 403, 'No puede modificar este OEI.');
    }
}
