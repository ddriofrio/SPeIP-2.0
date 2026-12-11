<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsuarioRequest;
use App\Http\Requests\InhabilitarRequest;
use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use App\Services\Admin\UsuarioService;
use App\Services\PasswordService;
use App\Support\Filters\UsuarioFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    private const ROLES_INSTITUCIONALES = ['operativo', 'revisor_institucional', 'auditor_interno'];

    public function __construct(private readonly UsuarioService $usuarios) {}

    // ── INDEX con filtros ──────────────────────────────────────
    public function index(Request $request)
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);

        $query = $entidad->usuarios()
            ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', [...self::ROLES_INSTITUCIONALES, 'auditor']))
            ->with('rol');

        UsuarioFilter::aplicar($query, $request);

        $criterio = $request->input('criterio', 'nombre');
        $usuarios = ($criterio === 'estado' && $request->estado === 'inhabilitado')
            ? $query->withTrashed()->orderBy('apellidos')->paginate(10)
            : $query->orderBy('apellidos')->paginate(10);

        $roles = Rol::whereIn('nombre_rol', [...self::ROLES_INSTITUCIONALES, 'auditor'])->get();

        return view('admin.usuarios.index', compact('usuarios', 'entidad', 'roles'));
    }

    // ── CREATE ────────────────────────────────────────────────
    public function create()
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $roles = Rol::whereIn('nombre_rol', self::ROLES_INSTITUCIONALES)->get();

        return view('admin.usuarios.create', compact('roles', 'entidad'));
    }

    // ── STORE con validación de dominio ───────────────────────
    public function store(UsuarioRequest $request)
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);

        $user = $this->usuarios->crear($entidad, $request->validated());

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} creado. Contraseña temporal: ".PasswordService::TEMPORAL);
    }

    // ── SHOW ──────────────────────────────────────────────────
    public function show(User $user)
    {
        $this->authorize('gestionar', $user);
        $user->load('rol', 'entidad');

        return view('admin.usuarios.show', compact('user'));
    }

    // ── EDIT ──────────────────────────────────────────────────
    public function edit(User $user)
    {
        $this->authorize('gestionar', $user);
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $rolesPermitidos = self::ROLES_INSTITUCIONALES;
        if ($user->rol?->nombre_rol === 'auditor') {
            $rolesPermitidos[] = 'auditor';
        }
        $roles = Rol::whereIn('nombre_rol', $rolesPermitidos)->get();

        return view('admin.usuarios.edit', compact('user', 'roles', 'entidad'));
    }

    // ── UPDATE con validación de dominio ──────────────────────
    public function update(UsuarioRequest $request, User $user)
    {
        $this->usuarios->actualizar($user, $request->validated());

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} actualizado.");
    }

    // ── INHABILITAR: formulario ───────────────────────────────
    public function inhabilitarForm(User $user)
    {
        $this->authorize('gestionar', $user);

        return view('admin.usuarios.inhabilitar', compact('user'));
    }

    // ── INHABILITAR: ejecutar ─────────────────────────────────
    public function inhabilitar(InhabilitarRequest $request, User $user)
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);

        $this->usuarios->inhabilitar($user, $entidad, $request->validated('motivo_baja'));

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} inhabilitado. Histórico preservado.");
    }
}
