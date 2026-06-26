<?php

namespace Tests\Feature;

use App\Models\Entidad;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EntidadTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador',       'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo',           'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor',             'descripcion' => 'Test']);

        $rol = Rol::where('nombre_rol', 'super_administrador')->first();
        $this->superAdmin = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);
    }

    // ── 1. SuperAdmin puede ver listado de entidades ───────────────────────────
    public function test_superadmin_can_view_entidades_index(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('superadmin.entidades.index'));

        $response->assertStatus(200);
    }

    // ── 2. SuperAdmin puede ver formulario de crear entidad ───────────────────
    public function test_superadmin_can_view_create_entidad_form(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('superadmin.entidades.create'));

        $response->assertStatus(200);
    }

    // ── 3. SuperAdmin puede registrar una entidad ─────────────────────────────
    public function test_superadmin_can_store_entidad(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post(route('superadmin.entidades.store'), [
                'ruc' => '1850883024001',
                'razon_social' => 'GAD San Pedro de Pelileo',
                'tipo_entidad' => 'GAD',
                'correo_institucional' => 'info@pelileo.gob.ec',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('entidades', [
            'ruc' => '1850883024001',
            'razon_social' => 'GAD San Pedro de Pelileo',
        ]);
    }

    // ── 4. RUC duplicado es rechazado ─────────────────────────────────────────
    public function test_duplicate_ruc_is_rejected(): void
    {
        Entidad::create([
            'ruc' => '1850883024001',
            'razon_social' => 'Entidad existente',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'test@test.com',
            'estado' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('superadmin.entidades.store'), [
                'ruc' => '1850883024001',
                'razon_social' => 'Otra entidad',
                'tipo_entidad' => 'GAD',
                'correo_institucional' => 'otro@test.com',
            ]);

        $response->assertSessionHasErrors('ruc');
    }

    // ── 5. Operativo no puede acceder a entidades ─────────────────────────────
    public function test_operativo_cannot_access_entidades(): void
    {
        $rol = Rol::where('nombre_rol', 'operativo')->first();
        /** @var User $user */
        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($user)
            ->get(route('superadmin.entidades.index'));

        $response->assertStatus(403);
    }

    // ── 6. Entidad se puede inhabilitar con motivo ────────────────────────────
    public function test_entidad_can_be_inhabilitada(): void
    {
        $entidad = Entidad::create([
            'ruc' => '1850883024001',
            'razon_social' => 'GAD Pelileo',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@pelileo.gob.ec',
            'estado' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('superadmin.entidades.inhabilitar', $entidad), [
                'motivo_baja' => 'Entidad fusionada con otro GAD por resolución ministerial.',
            ]);

        $response->assertRedirect(route('superadmin.entidades.index'));
        $this->assertSoftDeleted('entidades', ['id' => $entidad->id]);
    }
}
