<?php

namespace App\Http\Controllers;

use App\Models\Entidad;
use Illuminate\Http\Request;

class EntidadController extends Controller
{
    // 1. Consultar todas las entidades
    public function index()
    {
        $entidades = Entidad::all();
        return view('entidades.index', compact('entidades'));
    }

    // 2. Mostrar formulario de creación
    public function create()
    {
        return view('entidades.create');
    }

    // 3. Registrar nueva entidad
    public function store(Request $request)
    {
        $request->validate([
            'ruc' => 'required|unique:entidades',
            'nombre' => 'required',
            'tipo' => 'required',
            'correo' => 'required|email',
            'telefono' => 'required',
        ]);

        Entidad::create($request->all() + ['estado' => 'ACTIVO']);

        return redirect()->route('entidades.index')
                         ->with('success', 'Entidad registrada correctamente.');
    }

    // 4. Consultar entidad por ID
    public function show($id)
    {
        $entidad = Entidad::findOrFail($id);
        return view('entidades.show', compact('entidad'));
    }

    // 5. Editar entidad
    public function edit($id)
    {
        $entidad = Entidad::findOrFail($id);
        return view('entidades.edit', compact('entidad'));
    }

    // 6. Actualizar entidad
    public function update(Request $request, $id)
    {
        $entidad = Entidad::findOrFail($id);

        $entidad->update($request->all());

        return redirect()->route('entidades.index')
                         ->with('success', 'Datos de la entidad actualizados correctamente.');
    }

    // 7. Inhabilitar entidad (eliminación lógica)
    public function destroy($id)
    {
        $entidad = Entidad::findOrFail($id);
        $entidad->estado = 'INACTIVO';
        $entidad->save();

        return redirect()->route('entidades.index')
                         ->with('success', 'Entidad inhabilitada correctamente.');
    }

    // 8. Consulta por criterio
    public function search(Request $request)
    {
        $query = Entidad::query();

        if ($request->filled('ruc')) {
            $query->where('ruc', $request->ruc);
        }
        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', "%{$request->nombre}%");
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $entidades = $query->get();

        return view('entidades.index', compact('entidades'));
    }
}
