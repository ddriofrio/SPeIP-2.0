<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProyectoTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Oei $oei;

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

        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Test',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $opnd = Opnd::create([
            'plan_id' => $plan->id,
            'user_id' => $this->operativo->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Mejorar condiciones de vida',
            'estado' => true,
        ]);

        $this->oei = Oei::create([
            'opnd_id' => $opnd->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Fortalecer capacidades',
            'estado' => true,
        ]);
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_proyectos(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.proyecto.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_proyecto(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.proyecto.store'), [
                'oei_id' => $this->oei->id,
                'nombre' => 'Proyecto Test',
                'descripcion' => 'Descripción del proyecto',
                'tipo_proyecto' => 'PIP',
                'fecha_inicio' => '2025-01-01',
                'fecha_fin' => '2026-12-31',
                'monto_total' => 50000.00,
            ])
            ->assertRedirect(route('planificacion.proyecto.index'));

        $this->assertDatabaseHas('proyectos', ['nombre' => 'Proyecto Test']);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_su_proyecto(): void
    {
        $proyecto = Proyecto::create([
            'oei_id' => $this->oei->id,
            'user_id' => $this->operativo->id,
            'cup' => 'CUP-2025-TST-001',
            'nombre' => 'Proyecto de prueba',
            'descripcion' => 'Descripción',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2025-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 50000.00,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.proyecto.show', $proyecto))
            ->assertStatus(200);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_proyecto(): void
    {
        $proyecto = Proyecto::create([
            'oei_id' => $this->oei->id,
            'user_id' => $this->operativo->id,
            'cup' => 'CUP-2025-TST-002',
            'nombre' => 'Proyecto original',
            'descripcion' => 'Descripción',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2025-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 50000.00,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.proyecto.update', $proyecto), [
                'oei_id' => $this->oei->id,
                'nombre' => 'Proyecto actualizado',
                'descripcion' => 'Descripción actualizada',
                'tipo_proyecto' => 'PDS',
                'fecha_inicio' => '2025-01-01',
                'fecha_fin' => '2026-12-31',
                'monto_total' => 75000.00,
            ])
            ->assertRedirect(route('planificacion.proyecto.index'));

        $this->assertDatabaseHas('proyectos', ['id' => $proyecto->id, 'nombre' => 'Proyecto actualizado']);
    }

    // ── 5. Inhabilitar (borrado suave) ──────────────────────────────────────────
    public function test_operativo_puede_inhabilitar_su_proyecto(): void
    {
        $proyecto = Proyecto::create([
            'oei_id' => $this->oei->id,
            'user_id' => $this->operativo->id,
            'cup' => 'CUP-2025-TST-003',
            'nombre' => 'Proyecto a inhabilitar',
            'descripcion' => 'Descripción',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2025-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 50000.00,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->delete(route('planificacion.proyecto.inhabilitar', $proyecto))
            ->assertRedirect(route('planificacion.proyecto.index'));

        $this->assertSoftDeleted('proyectos', ['id' => $proyecto->id]);
    }
}
