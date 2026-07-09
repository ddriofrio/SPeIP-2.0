<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\User;
use App\Services\PasswordService;
use App\Support\Filters\UsuarioFilter;
use Illuminate\Http\Request;

class SuperAdminUsuarioController extends Controller
{
    public function __construct(private readonly PasswordService $passwordService) {}

    public function index(Request $request)
    {
        $query = User::with(['rol', 'entidad'])
            ->withTrashed()
            ->whereHas('rol', fn ($q) => $q->whereNotIn('nombre_rol', ['super_administrador']));

        UsuarioFilter::aplicar($query, $request);

        $usuarios = $query->orderBy('apellidos')->paginate(20);
        $entidades = Entidad::orderBy('razon_social')->get();

        return view('superadmin.usuarios.index', compact('usuarios', 'entidades'));
    }

    public function show(User $user)
    {
        $user->load('rol', 'entidad');

        return view('superadmin.usuarios.show', compact('user'));
    }

    // ── RESETEAR CONTRASEÑA: solo SuperAdmin, para cualquier usuario ──
    public function resetPassword(User $user)
    {
        $password = $this->passwordService->resetear($user);

        return redirect()
            ->route('superadmin.usuarios.index')
            ->with('success', "Contraseña de {$user->nombre_completo} restablecida a: ".$password);
    }
}
