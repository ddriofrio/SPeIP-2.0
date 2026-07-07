<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OeiTest extends TestCase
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

    public function test_operativo_puede_ver_lista_oei(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.oei.index'))
            ->assertStatus(200);
    }

    public function test_operativo_puede_crear_oei(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.oei.store'), [
                'opnd_id' => $this->opnd->id,
                'nombre' => 'Fortalecer capacidades institucionales',
                'descripcion' => 'Descripción del OEI',
            ])
            ->assertRedirect(route('planificacion.oei.index'));

        $this->assertDatabaseHas('oeis', [
            'nombre' => 'Fortalecer capacidades institucionales',
            'user_id' => $this->operativo->id,
            'opnd_id' => $this->opnd->id,
        ]);
    }

    public function test_operativo_no_puede_editar_oei_ajeno(): void
    {
        $otro = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);

        $oei = Oei::create([
            'opnd_id' => $this->opnd->id,
            'user_id' => $otro->id,
            'nombre' => 'OEI ajeno',
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.oei.edit', $oei))
            ->assertStatus(403);
    }
}
