<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EntidadController extends Controller
{
    private const PASSWORD_TEMPORAL = 'Clave123';

    // ── INDEX ─────────────────────────────────────────────────
    public function index()
    {
        $entidades = Entidad::withTrashed()
            ->with(['usuarios' => fn ($q) => $q->whereHas('rol',
                fn ($r) => $r->where('nombre_rol', 'administrador')
            )])
            ->orderBy('razon_social')
            ->paginate(15);

        return view('superadmin.entidades.index', compact('entidades'));
    }

    // ── CREATE ────────────────────────────────────────────────
    public function create()
    {
        $tipos = [
            'Función Ejecutiva', 'Función del Estado', 'Empresas Públicas',
            'Entidades Financieras Públicas', 'Instituciones de Seguridad Social', 'GAD',
        ];

        return view('superadmin.entidades.create', compact('tipos'));
    }

    // ── STORE ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'ruc' => ['required', 'digits:13', 'unique:entidades,ruc'],
            'razon_social' => ['required', 'string', 'max:255'],
            'tipo_entidad' => ['required', Rule::in([
                'Función Ejecutiva', 'Función del Estado', 'Empresas Públicas',
                'Entidades Financieras Públicas', 'Instituciones de Seguridad Social', 'GAD',
            ])],
            'correo_institucional' => ['required', 'email', 'max:255'],
        ]);

        $entidad = Entidad::create([
            'ruc' => $request->ruc,
            'razon_social' => $request->razon_social,
            'tipo_entidad' => $request->tipo_entidad,
            'correo_institucional' => $request->correo_institucional,
            'estado' => true,
        ]);

        return redirect()
            ->route('superadmin.entidades.crearAdmin', $entidad)
            ->with('success', "Entidad «{$entidad->razon_social}» registrada. Asigne su administrador.");
    }

    // ── SHOW ──────────────────────────────────────────────────
    public function show(Entidad $entidad)
    {
        $entidad->load(['usuarios.rol']);
        $administrador = $entidad->administrador;
        $usuarios = $entidad->usuariosActivos()
            ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', ['operativo', 'auditor']))
            ->get();

        return view('superadmin.entidades.show', compact('entidad', 'administrador', 'usuarios'));
    }

    // ── EDIT ──────────────────────────────────────────────────
    public function edit(Entidad $entidad)
    {
        $tipos = [
            'Función Ejecutiva', 'Función del Estado', 'Empresas Públicas',
            'Entidades Financieras Públicas', 'Instituciones de Seguridad Social', 'GAD',
        ];

        return view('superadmin.entidades.edit', compact('entidad', 'tipos'));
    }

    // ── UPDATE ────────────────────────────────────────────────
    public function update(Request $request, Entidad $entidad)
    {
        $request->validate([
            'razon_social' => ['required', 'string', 'max:255'],
            'correo_institucional' => ['required', 'email', 'max:255'],
            'tipo_entidad' => ['required', Rule::in([
                'Función Ejecutiva', 'Función del Estado', 'Empresas Públicas',
                'Entidades Financieras Públicas', 'Instituciones de Seguridad Social', 'GAD',
            ])],
        ]);

        $entidad->update($request->only('razon_social', 'correo_institucional', 'tipo_entidad'));

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Entidad «{$entidad->razon_social}» actualizada.");
    }

    // ── INHABILITAR: formulario ───────────────────────────────
    public function inhabilitarForm(Entidad $entidad)
    {
        return view('superadmin.entidades.inhabilitar', compact('entidad'));
    }

    // ── INHABILITAR: ejecutar ─────────────────────────────────
    public function inhabilitar(Request $request, Entidad $entidad)
    {
        $request->validate([
            'motivo_baja' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        User::where('entidad_id', $entidad->id)->update(['estado' => false]);

        $userIds = User::where('entidad_id', $entidad->id)->pluck('id')->toArray();
        if (! empty($userIds)) {
            $entidad->usuarios()->updateExistingPivot($userIds, ['estado' => false]);
        }

        $entidad->update([
            'estado' => false,
            'motivo_baja' => $request->motivo_baja,
        ]);

        $entidad->delete();

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Entidad «{$entidad->razon_social}» inhabilitada. Histórico preservado.");
    }

    // ── CREAR ADMIN: formulario ───────────────────────────────
    public function crearAdmin(Entidad $entidad)
    {
        return view('superadmin.entidades.crear_admin', compact('entidad'));
    }

    // ── CREAR ADMIN: guardar con validación de dominio ────────
    public function storeAdmin(Request $request, Entidad $entidad)
    {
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
        ]);

        $rol = Rol::where('nombre_rol', 'administrador')->firstOrFail();
        $username = Str::slug($request->nombres.'.'.$request->apellidos, '.');

        $admin = User::create([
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
            'rol_id' => $rol->id,
            'entidad_id' => $entidad->id,
        ]);

        $entidad->usuarios()->attach($admin->id, ['estado' => true]);

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Administrador {$admin->nombre_completo} asignado. Contraseña temporal: ".self::PASSWORD_TEMPORAL);
    }

    // ── EDITAR ADMIN ──────────────────────────────────────────
    public function editAdmin(Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        abort_unless($admin, 404, 'Sin administrador asignado.');

        return view('superadmin.entidades.edit_admin', compact('entidad', 'admin'));
    }

    // ── ACTUALIZAR ADMIN con validación de dominio ────────────
    public function updateAdmin(Request $request, Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        $dominio = $entidad->dominio;
        abort_unless($admin, 404);

        $request->validate([
            'cedula' => ['required', 'digits:10', Rule::unique('users', 'cedula')->ignore($admin->id)],
            'nombres' => ['required', 'string', 'max:150'],
            'apellidos' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($admin->id),
                function ($attribute, $value, $fail) use ($dominio) {
                    if (! str_ends_with($value, '@'.$dominio)) {
                        $fail("El correo debe pertenecer al dominio institucional @{$dominio}");
                    }
                },
            ],
            'cargo' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ]);

        $admin->update($request->only('cedula', 'nombres', 'apellidos', 'email', 'cargo', 'telefono'));

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', 'Administrador actualizado correctamente.');
    }

    // ── RESETEAR CONTRASEÑA DEL ADMIN ──────────────────────────
    public function resetPasswordAdmin(Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        abort_unless($admin, 404, 'Esta entidad no tiene administrador asignado.');

        $admin->update([
            'password' => Hash::make(self::PASSWORD_TEMPORAL),
            'must_change_password' => true,
        ]);

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Contraseña de {$admin->nombre_completo} restablecida a: ".self::PASSWORD_TEMPORAL);
    }
}
