<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanInstitucionalTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Entidad $entidad;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador',       'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo',           'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor',             'descripcion' => 'Test']);

        $this->entidad = Entidad::create([
            'ruc' => '1760003770001',
            'razon_social' => 'Entidad Test',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@test.gob.ec',
            'estado' => true,
        ]);

        $this->operativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);

        $this->entidad->usuarios()->attach($this->operativo->id, ['estado' => true]);
    }

    // ── 1. Operativo puede ver su lista de planes ──────────────────────────────
    public function test_operativo_puede_ver_lista_planes(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.index'))
            ->assertStatus(200);
    }

    // ── 2. Operativo puede crear un plan ──────────────────────────────────────
    public function test_operativo_puede_crear_plan(): void
    {
        $response = $this->actingAs($this->operativo)
            ->post(route('planificacion.plan.store'), [
                'nombre' => 'Plan Estratégico 2025-2029',
                'descripcion' => 'Plan de prueba',
                'mision' => 'Misión de prueba',
                'vision' => 'Visión de prueba',
                'anio_inicio' => 2025,
                'anio_fin' => 2029,
            ]);

        $response->assertRedirect(route('planificacion.plan.index'));
        $this->assertDatabaseHas('planes_institucionales', [
            'nombre' => 'Plan Estratégico 2025-2029',
            'user_id' => $this->operativo->id,
            'entidad_id' => $this->entidad->id,
        ]);
    }

    // ── 3. Operativo puede ver detalle de su plan ─────────────────────────────
    public function test_operativo_puede_ver_detalle_plan(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Test',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.show', $plan))
            ->assertStatus(200);
    }

    // ── 4. Operativo puede editar su plan ─────────────────────────────────────
    public function test_operativo_puede_editar_su_plan(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Original',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.plan.update', $plan), [
                'nombre' => 'Plan Actualizado',
                'anio_inicio' => 2025,
                'anio_fin' => 2029,
            ]);

        $this->assertDatabaseHas('planes_institucionales', ['nombre' => 'Plan Actualizado']);
    }

    // ── 5. Operativo no puede editar plan de otro usuario ─────────────────────
    public function test_operativo_no_puede_editar_plan_ajeno(): void
    {
        $otroOperativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);

        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $otroOperativo->id,
            'nombre' => 'Plan Ajeno',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.edit', $plan))
            ->assertStatus(403);
    }
}
