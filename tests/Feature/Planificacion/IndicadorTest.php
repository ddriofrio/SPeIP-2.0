<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndicadorTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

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

        $oei = Oei::create([
            'opnd_id' => $opnd->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'OEI Test',
            'estado' => true,
        ]);

        $proyecto = Proyecto::create([
            'oei_id' => $oei->id,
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
            'proyecto_id' => $proyecto->id,
            'oei_id' => $oei->id,
            'nombre_meta' => 'Meta Test',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 100,
        ]);
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_lista_indicadores(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.indicador.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_indicador(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.indicador.store'), [
                'meta_id' => $this->meta->id,
                'nombre_indicador' => 'Indicador de prueba',
                'descripcion' => 'Descripción de prueba',
                'tipo_indicador' => 'Ascendente',
                'unidad_medida' => 'Porcentaje',
            ])
            ->assertRedirect(route('planificacion.indicador.index'));

        $this->assertDatabaseHas('indicadores', [
            'meta_id' => $this->meta->id,
            'nombre_indicador' => 'Indicador de prueba',
        ]);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_su_indicador(): void
    {
        $indicador = Indicador::create([
            'meta_id' => $this->meta->id,
            'nombre_indicador' => 'Indicador Test',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.indicador.show', $indicador))
            ->assertStatus(200);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_indicador(): void
    {
        $indicador = Indicador::create([
            'meta_id' => $this->meta->id,
            'nombre_indicador' => 'Indicador Test',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.indicador.update', $indicador), [
                'nombre_indicador' => 'Indicador actualizado',
                'tipo_indicador' => 'Descendente',
                'unidad_medida' => 'Número',
            ])
            ->assertRedirect(route('planificacion.indicador.index'));

        $this->assertDatabaseHas('indicadores', ['id' => $indicador->id, 'nombre_indicador' => 'Indicador actualizado']);
    }

    // ── 5. Eliminar ─────────────────────────────────────────────────────────────
    public function test_operativo_puede_eliminar_su_indicador(): void
    {
        $indicador = Indicador::create([
            'meta_id' => $this->meta->id,
            'nombre_indicador' => 'Indicador Test',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->delete(route('planificacion.indicador.destroy', $indicador))
            ->assertRedirect(route('planificacion.indicador.index'));

        $this->assertDatabaseMissing('indicadores', ['id' => $indicador->id]);
    }

    // ── 6. Validación: una meta solo admite un indicador ────────────────────────
    public function test_no_se_puede_crear_un_segundo_indicador_para_la_misma_meta(): void
    {
        Indicador::create([
            'meta_id' => $this->meta->id,
            'nombre_indicador' => 'Indicador original',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->post(route('planificacion.indicador.store'), [
                'meta_id' => $this->meta->id,
                'nombre_indicador' => 'Indicador duplicado',
                'tipo_indicador' => 'Descendente',
                'unidad_medida' => 'Número',
            ])
            ->assertSessionHasErrors('meta_id');

        $this->assertDatabaseCount('indicadores', 1);
    }
}
