<?php

namespace Tests\Feature\Planificacion;

use App\Models\Ods;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OdsTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor', 'descripcion' => 'Test']);

        $this->operativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);
    }

    public function test_operativo_puede_crear_ods(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.ods.store'), [
                'numero' => 1,
                'meta_codigo' => '1.1',
                'descripcion' => 'Descripción de prueba',
            ])
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertDatabaseHas('ods_entidad', [
            'user_id' => $this->operativo->id,
            'numero' => 1,
            'nombre' => Ods::catalogo()[1],
        ]);
    }

    public function test_operativo_no_puede_ver_ods_ajeno(): void
    {
        $otro = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);

        $od = Ods::create([
            'user_id' => $otro->id,
            'numero' => 2,
            'nombre' => Ods::catalogo()[2],
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.ods.show', $od))
            ->assertStatus(403);
    }
}
