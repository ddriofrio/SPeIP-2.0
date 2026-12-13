<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Meta;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Oei $oei;

    private Proyecto $proyecto;

    private Meta $meta;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno', 'descripcion' => 'Test']);

        $entidad = Entidad::create([
            'ruc' => '1760003770001',
            'razon_social' => 'Entidad Test',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@test.gob.ec',
            'estado' => true,
        ]);

        $this->operativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $entidad->id,
            'must_change_password' => false,
        ]);

        $plan = PlanInstitucional::create([
            'entidad_id' => $entidad->id,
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
            'nombre' => 'OEI Test',
            'estado' => true,
        ]);

        $this->proyecto = Proyecto::create([
            'oei_id' => $this->oei->id,
            'user_id' => $this->operativo->id,
            'cup' => 'CUP-2026-TST-001',
            'nombre' => 'Proyecto Test',
            'descripcion' => 'Descripción del proyecto de prueba',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2026-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 1000,
            'estado' => true,
        ]);

        $this->meta = Meta::create([
            'proyecto_id' => $this->proyecto->id,
            'oei_id' => $this->oei->id,
            'nombre_meta' => 'Meta Test',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 100,
        ]);
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_lista_metas(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.meta.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_meta(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.meta.store'), [
                'proyecto_id' => $this->proyecto->id,
                'nombre_meta' => 'Meta de prueba',
                'descripcion' => 'Descripción de prueba',
                'linea_base' => 0,
                'valor_actual' => 0,
                'valor_esperado' => 100,
            ])
            ->assertRedirect(route('planificacion.meta.index'));

        // El oei_id debe quedar derivado automáticamente del proyecto elegido.
        $this->assertDatabaseHas('metas', [
            'proyecto_id' => $this->proyecto->id,
            'oei_id' => $this->oei->id,
            'nombre_meta' => 'Meta de prueba',
        ]);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_su_meta(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.meta.show', $this->meta))
            ->assertStatus(200);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_meta(): void
    {
        $this->actingAs($this->operativo)
            ->put(route('planificacion.meta.update', $this->meta), [
                'nombre_meta' => 'Meta actualizada',
                'linea_base' => 0,
                'valor_actual' => 10,
                'valor_esperado' => 100,
            ])
            ->assertRedirect(route('planificacion.meta.index'));

        $this->assertDatabaseHas('metas', ['id' => $this->meta->id, 'nombre_meta' => 'Meta actualizada']);
    }

    // ── 5. Eliminar ─────────────────────────────────────────────────────────────
    public function test_operativo_puede_eliminar_su_meta(): void
    {
        $this->actingAs($this->operativo)
            ->delete(route('planificacion.meta.destroy', $this->meta))
            ->assertRedirect(route('planificacion.meta.index'));

        $this->assertDatabaseMissing('metas', ['id' => $this->meta->id]);
    }

    // ── 6. Validación: el proyecto debe existir ─────────────────────────────────
    public function test_no_se_puede_crear_meta_con_proyecto_inexistente(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.meta.store'), [
                'proyecto_id' => 999999,
                'nombre_meta' => 'Meta con proyecto inválido',
                'linea_base' => 0,
                'valor_actual' => 0,
                'valor_esperado' => 100,
            ])
            ->assertSessionHasErrors('proyecto_id');

        $this->assertDatabaseMissing('metas', [
            'nombre_meta' => 'Meta con proyecto inválido',
        ]);
    }
}
