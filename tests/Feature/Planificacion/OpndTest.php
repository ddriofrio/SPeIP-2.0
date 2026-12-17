<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpndTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Entidad $entidad;

    private PlanInstitucional $plan;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador',       'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo',           'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno',     'descripcion' => 'Test']);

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

        $this->plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Test',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_lista_opnd(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.opnd.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_opnd(): void
    {
        $response = $this->actingAs($this->operativo)
            ->post(route('planificacion.opnd.store'), [
                'plan_id' => $this->plan->id,
                'eje' => 'Social',
                'numero' => 1,
                'nombre' => 'Mejorar las condiciones de vida de la población de forma integral, promoviendo el acceso equitativo a la salud, educación, cultura y el deporte.',
                'descripcion' => 'Descripción de prueba',
            ]);

        $response->assertRedirect(route('planificacion.opnd.index'));
        $this->assertDatabaseHas('opnds', [
            'plan_id' => $this->plan->id,
            'eje' => 'Social',
            'numero' => 1,
            'user_id' => $this->operativo->id,
        ]);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_su_opnd(): void
    {
        $opnd = Opnd::create([
            'plan_id' => $this->plan->id,
            'user_id' => $this->operativo->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Objetivo de prueba',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.opnd.show', $opnd))
            ->assertStatus(200);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_opnd(): void
    {
        $opnd = Opnd::create([
            'plan_id' => $this->plan->id,
            'user_id' => $this->operativo->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Objetivo original',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.opnd.update', $opnd), [
                'plan_id' => $this->plan->id,
                'eje' => 'Institucional',
                'numero' => 9,
                'nombre' => 'Propender la construcción de un Estado eficiente, transparente y orientado al bienestar social.',
            ])
            ->assertRedirect(route('planificacion.opnd.index'));

        $this->assertDatabaseHas('opnds', ['nombre' => 'Propender la construcción de un Estado eficiente, transparente y orientado al bienestar social.']);
    }

    // ── 5. Eliminar (borrado suave) ─────────────────────────────────────────────
    public function test_operativo_puede_eliminar_su_opnd(): void
    {
        $opnd = Opnd::create([
            'plan_id' => $this->plan->id,
            'user_id' => $this->operativo->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Objetivo a eliminar',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->delete(route('planificacion.opnd.destroy', $opnd))
            ->assertRedirect(route('planificacion.opnd.index'));

        $this->assertSoftDeleted('opnds', ['id' => $opnd->id]);
    }

    // ── 6. API auxiliar por eje ──────────────────────────────────────────────────
    public function test_api_por_eje_retorna_objetivos(): void
    {
        $this->actingAs($this->operativo)
            ->getJson(route('planificacion.opnd.porEje', 'Social'))
            ->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonStructure([['numero', 'nombre']]);
    }
}
