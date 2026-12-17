<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return match ($user->rol->nombre_rol) {
            'super_administrador' => redirect()->route('dashboard')
                ->with('success', 'Contraseña actualizada. Bienvenido.'),
            'administrador' => redirect()->route('admin.usuarios.index')
                ->with('success', 'Contraseña actualizada. Bienvenido.'),
            'operativo' => redirect()->route('planificacion.plan.index')
                ->with('success', 'Contraseña actualizada. Bienvenido.'),
            'revisor_institucional' => redirect()->route('planificacion.seguimiento.index')
                ->with('success', 'Contraseña actualizada. Bienvenido.'),
            'auditor_interno' => redirect()->route('auditoria.bitacora.index')
                ->with('success', 'Contraseña actualizada. Bienvenido.'),
            default => abort(403, 'El rol de esta cuenta no tiene una ruta de inicio asignada.'),
        };
    }
}
