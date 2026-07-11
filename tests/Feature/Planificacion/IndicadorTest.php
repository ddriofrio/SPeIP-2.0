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
        Rol::create(['nombre_rol' => 'auditor', 'descripcion' => 'Test']);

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

    public function test_operativo_no_puede_ver_indicador_ajeno(): void
    {
        $otro = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);

        $oeiAjeno = Oei::create([
            'opnd_id' => $this->meta->oei->opnd_id,
            'user_id' => $otro->id,
            'nombre' => 'OEI ajeno',
            'estado' => true,
        ]);

        $proyectoAjeno = Proyecto::create([
            'oei_id' => $oeiAjeno->id,
            'user_id' => $otro->id,
            'cup' => 'CUP-2026-TST-002',
            'nombre' => 'Proyecto ajeno',
            'descripcion' => 'Descripción del proyecto ajeno',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2026-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 500,
            'estado' => true,
        ]);

        $metaAjena = Meta::create([
            'proyecto_id' => $proyectoAjeno->id,
            'oei_id' => $oeiAjeno->id,
            'nombre_meta' => 'Meta ajena',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 10,
        ]);

        $indicadorAjeno = Indicador::create([
            'meta_id' => $metaAjena->id,
            'nombre_indicador' => 'Indicador ajeno',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.indicador.show', $indicadorAjeno))
            ->assertStatus(403);
    }
}
