<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // ── INDEX ─────────────────────────────────────────────────
    public function index()
    {
        /** @var User $auth */
        $auth = Auth::user();

        $usuarios = User::with('rol')
            ->where('entidad_id', $auth->entidad_id)
            ->whereHas('rol', fn($q) => $q->whereIn('nombre_rol', ['operativo', 'auditor']))
            ->orderBy('apellidos')
            ->paginate(15);

        return view('admin.usuarios.index', compact('usuarios'));
    }

    // ── SHOW ──────────────────────────────────────────────────
    public function show(User $user)
    {
        $this->autorizar($user);
        $user->load('rol', 'entidad');
        return view('admin.usuarios.show', compact('user'));
    }

    // ── CREATE ────────────────────────────────────────────────
    public function create()
    {
        $roles = Rol::whereIn('nombre_rol', ['operativo', 'auditor'])->get();
        return view('admin.usuarios.create', compact('roles'));
    }

    // ── STORE ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        /** @var User $auth */
        $auth = Auth::user();

        $request->validate([
            'cedula'    => ['required', 'digits:10', 'unique:users,cedula'],
            'nombres'   => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'cargo'     => ['required', 'string', 'max:150'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'rol_id'    => ['required', 'exists:roles,id'],
        ]);

        $username     = Str::slug($request->nombres . '.' . $request->apellidos, '.');
        $passwordTemp = Str::random(10);

        User::create([
            'cedula'               => $request->cedula,
            'nombres'              => $request->nombres,
            'apellidos'            => $request->apellidos,
            'username'             => $username,
            'email'                => $request->email,
            'telefono'             => $request->telefono,
            'cargo'                => $request->cargo,
            'password'             => Hash::make($passwordTemp),
            'estado'               => true,
            'must_change_password' => true,
            'rol_id'               => $request->rol_id,
            'entidad_id'           => $auth->entidad_id,
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    // ── EDIT ──────────────────────────────────────────────────
    public function edit(User $user)
    {
        $this->autorizar($user);
        $roles = Rol::whereIn('nombre_rol', ['operativo', 'auditor'])->get();
        return view('admin.usuarios.edit', compact('user', 'roles'));
    }

    // ── UPDATE ────────────────────────────────────────────────
    public function update(Request $request, User $user)
    {
        $this->autorizar($user);

        $request->validate([
            'cedula'    => ['required', 'digits:10', Rule::unique('users', 'cedula')->ignore($user->id)],
            'nombres'   => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'cargo'     => ['required', 'string', 'max:150'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'rol_id'    => ['required', 'exists:roles,id'],
        ]);

        $user->update($request->only(
            'cedula', 'nombres', 'apellidos',
            'email', 'telefono', 'cargo', 'rol_id'
        ));

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} actualizado.");
    }

    // ── INHABILITAR: formulario ───────────────────────────────
    public function inhabilitarForm(User $user)
    {
        $this->autorizar($user);
        return view('admin.usuarios.inhabilitar', compact('user'));
    }

    // ── INHABILITAR: ejecutar ─────────────────────────────────
    public function inhabilitar(Request $request, User $user)
    {
        $this->autorizar($user);

        $request->validate([
            'motivo_baja' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $user->update([
            'estado'      => false,
            'motivo_baja' => $request->motivo_baja,
        ]);

        $user->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} inhabilitado. Histórico preservado.");
    }

    // ── HELPER: solo admin de la misma entidad ────────────────
    private function autorizar(User $user): void
    {
        /** @var User $auth */
        $auth = Auth::user();
        abort_unless(
            $auth->esAdministrador() && $user->entidad_id === $auth->entidad_id,
            403,
            'No tiene permiso para gestionar este usuario.'
        );
    }
}