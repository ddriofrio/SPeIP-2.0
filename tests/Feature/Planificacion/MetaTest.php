<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Meta;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Oei $oei;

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

        $this->oei = Oei::create([
            'opnd_id' => $opnd->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'OEI Test',
            'estado' => true,
        ]);
    }

    public function test_operativo_puede_crear_meta(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.meta.store'), [
                'oei_id' => $this->oei->id,
                'nombre_meta' => 'Meta de prueba',
                'descripcion' => 'Descripción de prueba',
                'linea_base' => 0,
                'valor_actual' => 0,
                'valor_esperado' => 100,
            ])
            ->assertRedirect(route('planificacion.meta.index'));

        $this->assertDatabaseHas('metas', [
            'oei_id' => $this->oei->id,
            'nombre_meta' => 'Meta de prueba',
        ]);
    }

    public function test_operativo_no_puede_ver_meta_ajena(): void
    {
        $otro = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);

        $oeiAjeno = Oei::create([
            'opnd_id' => $this->oei->opnd_id,
            'user_id' => $otro->id,
            'nombre' => 'OEI ajeno',
            'estado' => true,
        ]);

        $metaAjena = Meta::create([
            'oei_id' => $oeiAjeno->id,
            'nombre_meta' => 'Meta ajena',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 10,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.meta.show', $metaAjena))
            ->assertStatus(403);
    }
}
