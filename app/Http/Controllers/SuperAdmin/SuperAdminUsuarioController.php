<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;

class SuperAdminUsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with(['rol', 'entidad'])
            ->withTrashed()
            ->whereHas('rol', fn ($q) => $q->whereNotIn('nombre_rol', ['super_administrador']))
            ->orderBy('apellidos')
            ->paginate(20);

        return view('superadmin.usuarios.index', compact('usuarios'));
    }

    public function show(User $user)
    {
        $user->load('rol', 'entidad');

        return view('superadmin.usuarios.show', compact('user'));
    }
}
