<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InhabilitarRequest;
use App\Http\Requests\SuperAdmin\AdministradorRequest;
use App\Http\Requests\SuperAdmin\EntidadRequest;
use App\Models\Entidad;
use App\Services\PasswordService;
use App\Services\SuperAdmin\EntidadService;

class EntidadController extends Controller
{
    public function __construct(private readonly EntidadService $entidades) {}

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
        $tipos = EntidadRequest::TIPOS;

        return view('superadmin.entidades.create', compact('tipos'));
    }

    // ── STORE ─────────────────────────────────────────────────
    public function store(EntidadRequest $request)
    {
        $entidad = $this->entidades->crear($request->validated());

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
            ->whereHas('rol', fn ($q) => $q->whereIn('nombre_rol', ['operativo', 'auditor', 'revisor_institucional', 'auditor_interno']))
            ->get();

        return view('superadmin.entidades.show', compact('entidad', 'administrador', 'usuarios'));
    }

    // ── EDIT ──────────────────────────────────────────────────
    public function edit(Entidad $entidad)
    {
        $tipos = EntidadRequest::TIPOS;

        return view('superadmin.entidades.edit', compact('entidad', 'tipos'));
    }

    // ── UPDATE ────────────────────────────────────────────────
    public function update(EntidadRequest $request, Entidad $entidad)
    {
        $this->entidades->actualizar($entidad, $request->validated());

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
    public function inhabilitar(InhabilitarRequest $request, Entidad $entidad)
    {
        $this->entidades->inhabilitar($entidad, $request->validated('motivo_baja'));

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
    public function storeAdmin(AdministradorRequest $request, Entidad $entidad)
    {
        $admin = $this->entidades->crearAdministrador($entidad, $request->validated());

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Administrador {$admin->nombre_completo} asignado. Contraseña temporal: ".PasswordService::TEMPORAL);
    }

    // ── EDITAR ADMIN ──────────────────────────────────────────
    public function editAdmin(Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        abort_unless($admin, 404, 'Sin administrador asignado.');

        return view('superadmin.entidades.edit_admin', compact('entidad', 'admin'));
    }

    // ── ACTUALIZAR ADMIN con validación de dominio ────────────
    public function updateAdmin(AdministradorRequest $request, Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        abort_unless($admin, 404);

        $this->entidades->actualizarAdministrador($admin, $request->validated());

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', 'Administrador actualizado correctamente.');
    }

    // ── RESETEAR CONTRASEÑA DEL ADMIN ──────────────────────────
    public function resetPasswordAdmin(Entidad $entidad)
    {
        $admin = $entidad->administrador()->first();
        abort_unless($admin, 404, 'Esta entidad no tiene administrador asignado.');

        $password = $this->entidades->resetearPasswordAdmin($admin);

        return redirect()
            ->route('superadmin.entidades.index')
            ->with('success', "Contraseña de {$admin->nombre_completo} restablecida a: ".$password);
    }
}
