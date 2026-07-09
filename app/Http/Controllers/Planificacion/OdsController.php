<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Models\Ods;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OdsController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $ods = Ods::where('user_id', $user->id)
            ->orderBy('numero')
            ->get();

        return view('planificacion.ods.index', compact('ods'));
    }

    public function create()
    {
        $catalogo = Ods::catalogo();

        return view('planificacion.ods.create', compact('catalogo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => ['required', 'integer', 'min:1', 'max:17'],
            'descripcion' => ['nullable', 'string'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $catalogo = Ods::catalogo();
        $nombre = $catalogo[$request->numero] ?? '';

        Ods::create([
            'user_id' => $user->id,
            'numero' => $request->numero,
            'nombre' => $nombre,
            'descripcion' => $request->descripcion,
            'estado' => true,
        ]);

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', "ODS {$request->numero}: {$nombre} registrado correctamente.");
    }

    public function show(Ods $od)
    {
        $this->autorizar($od);

        return view('planificacion.ods.show', compact('od'));
    }

    public function edit(Ods $od)
    {
        $this->autorizar($od);
        $catalogo = Ods::catalogo();

        return view('planificacion.ods.edit', compact('od', 'catalogo'));
    }

    public function update(Request $request, Ods $od)
    {
        $this->autorizar($od);

        $request->validate([
            'numero' => ['required', 'integer', 'min:1', 'max:17'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $catalogo = Ods::catalogo();
        $nombre = $catalogo[$request->numero] ?? '';

        $od->update([
            'numero' => $request->numero,
            'nombre' => $nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS actualizado correctamente.');
    }

    public function destroy(Ods $od)
    {
        $this->autorizar($od);
        $od->delete();

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS eliminado correctamente.');
    }

    private function autorizar(Ods $od): void
    {
        abort_unless($od->user_id === Auth::id(), 403, 'No puede modificar este ODS.');
    }
}
