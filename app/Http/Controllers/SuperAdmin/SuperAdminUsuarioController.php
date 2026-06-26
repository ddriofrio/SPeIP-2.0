<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminUsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['rol', 'entidad'])
            ->withTrashed()
            ->whereHas('rol', fn ($q) => $q->whereNotIn('nombre_rol', ['super_administrador']));

        $criterio = $request->input('criterio', 'nombre');

        switch ($criterio) {
            case 'nombre':
                if ($request->filled('valor')) {
                    $query->where(function ($q) use ($request) {
                        $q->where('nombres', 'like', "%{$request->valor}%")
                            ->orWhere('apellidos', 'like', "%{$request->valor}%");
                    });
                }
                break;

            case 'cedula':
                if ($request->filled('valor')) {
                    $query->where('cedula', 'like', "%{$request->valor}%");
                }
                break;

            case 'entidad':
                if ($request->filled('entidad_id')) {
                    $query->where('entidad_id', $request->entidad_id);
                }
                break;

            case 'estado':
                if ($request->filled('estado')) {
                    match ($request->estado) {
                        'activo' => $query->whereNull('deleted_at')->where('estado', true),
                        'inactivo' => $query->whereNull('deleted_at')->where('estado', false),
                        'inhabilitado' => $query->whereNotNull('deleted_at'),
                        default => null,
                    };
                }
                break;
        }

        $usuarios = $query->orderBy('apellidos')->paginate(20);
        $entidades = Entidad::orderBy('razon_social')->get();

        return view('superadmin.usuarios.index', compact('usuarios', 'entidades'));
    }

    public function show(User $user)
    {
        $user->load('rol', 'entidad');

        return view('superadmin.usuarios.show', compact('user'));
    }
}
