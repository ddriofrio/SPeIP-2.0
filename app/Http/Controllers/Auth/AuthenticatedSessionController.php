<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        // Si debe cambiar contraseña → forzar antes de entrar
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        // Redirigir según rol
        return match ($user->rol->nombre_rol) {
            'super_administrador' => redirect()->route('superadmin.entidades.index'),
            'administrador' => redirect()->route('admin.usuarios.index'),
            'operativo' => redirect()->route('planificacion.plan.index'),
            default => redirect()->route('planificacion.plan.index'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
