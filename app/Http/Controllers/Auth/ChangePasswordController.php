<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function show()
    {
        return view('auth.change-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        return match ($user->rol->nombre_rol) {
            'super_administrador' => redirect()->route('superadmin.entidades.index')
                                               ->with('success', 'Contraseña actualizada. Bienvenido.'),
            'administrador'       => redirect()->route('admin.usuarios.index')
                                               ->with('success', 'Contraseña actualizada. Bienvenido.'),
            default               => redirect()->route('dashboard')
                                               ->with('success', 'Contraseña actualizada. Bienvenido.'),
        };
    }
}