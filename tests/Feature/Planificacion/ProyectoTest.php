<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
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

    private Opnd $opnd;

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

        $this->opnd = Opnd::create([
            'plan_id' => $plan->id,
            'user_id' => $this->operativo->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Mejorar condiciones de vida',
            'estado' => true,
        ]);
    }

    // ── CRUD básico ───────────────────────────────────────────────────────────

    public function test_operativo_puede_ver_proyectos(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.proyecto.index'))
            ->assertStatus(200);
    }

    public function test_operativo_puede_crear_proyecto(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.proyecto.store'), [
                'opnd_id' => $this->opnd->id,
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

    public function test_proyecto_genera_cup_automatico(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.proyecto.store'), [
                'opnd_id' => $this->opnd->id,
                'nombre' => 'Proyecto CUP',
                'descripcion' => 'Descripción',
                'tipo_proyecto' => 'PDS',
                'fecha_inicio' => '2025-01-01',
                'fecha_fin' => '2026-12-31',
                'monto_total' => 10000.00,
            ]);

        $proyecto = Proyecto::first();
        $this->assertNotNull($proyecto);
        $this->assertStringStartsWith('CUP-', $proyecto->cup);
    }

    public function test_operativo_no_puede_editar_proyecto_ajeno(): void
    {
        $otro = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);

        $proyecto = Proyecto::create([
            'opnd_id' => $this->opnd->id,
            'user_id' => $otro->id,
            'cup' => 'CUP-2025-TST-001',
            'nombre' => 'Proyecto ajeno',
            'descripcion' => 'Descripción',
            'tipo_proyecto' => 'PMI',
            'fecha_inicio' => '2025-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 50000.00,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.proyecto.edit', $proyecto))
            ->assertStatus(403);
    }
}
