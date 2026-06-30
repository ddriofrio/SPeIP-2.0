<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private const PASSWORD_TEMPORAL = 'Clave123';

    // ── INDEX con filtros ──────────────────────────────────────
    public function index(Request $request)
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);

        $query = $entidad->usuarios()
            ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', ['operativo', 'auditor']))
            ->with('rol');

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

            case 'rol':
                if ($request->filled('rol_id')) {
                    $query->where('rol_id', $request->rol_id);
                }
                break;

            case 'estado':
                if ($request->filled('estado')) {
                    match ($request->estado) {
                        'activo' => $query->whereNull('users.deleted_at')->where('users.estado', true),
                        'inactivo' => $query->whereNull('users.deleted_at')->where('users.estado', false),
                        'inhabilitado' => $query->whereNotNull('users.deleted_at'),
                        default => null,
                    };
                }
                break;
        }

        if ($criterio === 'estado' && $request->estado === 'inhabilitado') {
            $usuarios = $query->withTrashed()->orderBy('apellidos')->paginate(15);
        } else {
            $usuarios = $query->orderBy('apellidos')->paginate(15);
        }

        $roles = Rol::whereIn('nombre_rol', ['operativo', 'auditor'])->get();

        return view('admin.usuarios.index', compact('usuarios', 'entidad', 'roles'));
    }

    // ── CREATE ────────────────────────────────────────────────
    public function create()
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $roles = Rol::whereIn('nombre_rol', ['operativo', 'auditor'])->get();

        return view('admin.usuarios.create', compact('roles', 'entidad'));
    }

    // ── STORE con validación de dominio ───────────────────────
    public function store(Request $request)
    {
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $dominio = $entidad->dominio;

        $request->validate([
            'cedula' => ['required', 'digits:10', 'unique:users,cedula'],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'unique:users,email',
                function ($attribute, $value, $fail) use ($dominio) {
                    if (! str_ends_with($value, '@'.$dominio)) {
                        $fail("El correo debe pertenecer al dominio institucional @{$dominio}");
                    }
                },
            ],
            'cargo' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'rol_id' => ['required', 'exists:roles,id'],
        ]);

        $username = Str::slug($request->nombres.'.'.$request->apellidos, '.');

        $user = User::create([
            'cedula' => $request->cedula,
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'username' => $username,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
            'password' => Hash::make(self::PASSWORD_TEMPORAL),
            'estado' => true,
            'must_change_password' => true,
            'rol_id' => $request->rol_id,
            'entidad_id' => $entidad->id,
        ]);

        $entidad->usuarios()->attach($user->id, ['estado' => true]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} creado. Contraseña temporal: ".self::PASSWORD_TEMPORAL);
    }

    // ── SHOW ──────────────────────────────────────────────────
    public function show(User $user)
    {
        $this->autorizar($user);
        $user->load('rol', 'entidad');

        return view('admin.usuarios.show', compact('user'));
    }

    // ── EDIT ──────────────────────────────────────────────────
    public function edit(User $user)
    {
        $this->autorizar($user);
        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $roles = Rol::whereIn('nombre_rol', ['operativo', 'auditor'])->get();

        return view('admin.usuarios.edit', compact('user', 'roles', 'entidad'));
    }

    // ── UPDATE con validación de dominio ──────────────────────
    public function update(Request $request, User $user)
    {
        $this->autorizar($user);

        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);
        $dominio = $entidad->dominio;

        $request->validate([
            'cedula' => ['required', 'digits:10', Rule::unique('users', 'cedula')->ignore($user->id)],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
                function ($attribute, $value, $fail) use ($dominio) {
                    if (! str_ends_with($value, '@'.$dominio)) {
                        $fail("El correo debe pertenecer al dominio institucional @{$dominio}");
                    }
                },
            ],
            'cargo' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'rol_id' => ['required', 'exists:roles,id'],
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

        /** @var User $auth */
        $auth = Auth::user();
        $entidad = Entidad::findOrFail($auth->entidad_id);

        $entidad->usuarios()->updateExistingPivot($user->id, ['estado' => false]);

        $user->update([
            'estado' => false,
            'motivo_baja' => $request->motivo_baja,
        ]);

        $user->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', "Usuario {$user->nombre_completo} inhabilitado. Histórico preservado.");
    }

    // ── HELPER ────────────────────────────────────────────────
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
