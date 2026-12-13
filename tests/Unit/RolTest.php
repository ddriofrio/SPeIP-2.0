<?php

namespace Tests\Unit;

use App\Models\Rol;
use App\Models\User;
use Database\Seeders\PermisoSeeder;
use Database\Seeders\RolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador',       'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo',           'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'revisor_institucional', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno',       'descripcion' => 'Test']);
    }

    // ── 1. Helper esSuperAdmin funciona ───────────────────────────────────────
    public function test_es_super_admin_returns_true_for_superadmin(): void
    {
        $rol = Rol::where('nombre_rol', 'super_administrador')->first();
        /** @var User $user */
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->assertTrue($user->esSuperAdmin());
        $this->assertFalse($user->esAdministrador());
        $this->assertFalse($user->esOperativo());
        $this->assertFalse($user->esAuditorInterno());
    }

    // ── 2. Helper esAdministrador funciona ────────────────────────────────────
    public function test_es_administrador_returns_true_for_administrador(): void
    {
        $rol = Rol::where('nombre_rol', 'administrador')->first();
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->assertFalse($user->esSuperAdmin());
        $this->assertTrue($user->esAdministrador());
    }

    // ── 3. Accessor nombre_completo funciona ──────────────────────────────────
    public function test_nombre_completo_accessor_returns_full_name(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'nombres' => 'Juan Carlos',
            'apellidos' => 'Pérez López',
        ]);

        $this->assertEquals('Juan Carlos Pérez López', $user->nombre_completo);
    }

    // ── 4. Los 4 roles existen en la BD ──────────────────────────────────────
    public function test_all_roles_exist(): void
    {
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'super_administrador']);
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'administrador']);
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'operativo']);
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'revisor_institucional']);
        $this->assertDatabaseHas('roles', ['nombre_rol' => 'auditor_interno']);
        $this->assertDatabaseMissing('roles', ['nombre_rol' => 'auditor']);
    }

    // ── 5. Usuario pertenece a un rol ─────────────────────────────────────────
    public function test_user_belongs_to_rol(): void
    {
        $rol = Rol::where('nombre_rol', 'auditor_interno')->first();
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->assertEquals('auditor_interno', $user->rol->nombre_rol);
    }

    public function test_revisor_institucional_helper_identifies_role(): void
    {
        $rol = Rol::where('nombre_rol', 'revisor_institucional')->first();
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->assertTrue($user->esRevisorInstitucional());
        $this->assertFalse($user->esAuditorInterno());
    }

    public function test_auditor_interno_helper_identifies_only_its_role(): void
    {
        $rol = Rol::where('nombre_rol', 'auditor_interno')->first();
        $user = User::factory()->create(['rol_id' => $rol->id]);

        $this->assertTrue($user->esAuditorInterno());
    }

    public function test_new_role_permissions_are_seeded_with_limited_actions(): void
    {
        $this->seed([RolSeeder::class, PermisoSeeder::class]);

        $revisor = Rol::where('nombre_rol', 'revisor_institucional')->firstOrFail();
        $auditorInterno = Rol::where('nombre_rol', 'auditor_interno')->firstOrFail();

        $this->assertTrue($revisor->tienePermiso('seguimientos.aprobar'));
        $this->assertFalse($revisor->tienePermiso('auditorias.informes.gestionar'));
        $this->assertTrue($auditorInterno->tienePermiso('bitacora.ver'));
        $this->assertFalse($auditorInterno->tienePermiso('seguimientos.aprobar'));
    }
}
