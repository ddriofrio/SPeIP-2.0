<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auditoria\BitacoraService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(private readonly BitacoraService $bitacora) {}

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
        $this->bitacora->registrar($user, $request, 200, 'inicio de sesión');

        // Si debe cambiar contraseña → forzar antes de entrar
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        // Redirigir según rol
        return match ($user->rol->nombre_rol) {
            'super_administrador' => redirect()->route('dashboard'),
            'administrador' => redirect()->route('admin.usuarios.index'),
            'operativo' => redirect()->route('planificacion.plan.index'),
            'revisor_institucional' => redirect()->route('planificacion.seguimiento.index'),
            'auditor_interno' => redirect()->route('auditoria.bitacora.index'),
            default => abort(403, 'El rol de esta cuenta no tiene una ruta de inicio asignada.'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            $this->bitacora->registrar($user, $request, 200, 'cierre de sesión');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
