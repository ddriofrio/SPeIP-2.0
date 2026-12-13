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

    private Ods $ods;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno', 'descripcion' => 'Test']);

        $this->operativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);

        $this->ods = Ods::create([
            'user_id' => $this->operativo->id,
            'numero' => 5,
            'nombre' => Ods::catalogo()[5],
            'estado' => true,
        ]);
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_lista_ods(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.ods.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_ods(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.ods.store'), [
                'numero' => 1,
                'metas_seleccionadas' => ['1.1'],
                'descripcion' => 'Descripción de prueba',
            ])
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertDatabaseHas('ods_entidad', [
            'user_id' => $this->operativo->id,
            'numero' => 1,
            'nombre' => Ods::catalogo()[1],
        ]);

        $this->assertDatabaseHas('ods_meta', [
            'codigo' => '1.1',
        ]);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_su_ods(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.ods.show', $this->ods))
            ->assertStatus(200);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_ods(): void
    {
        $this->actingAs($this->operativo)
            ->put(route('planificacion.ods.update', $this->ods), [
                'numero' => 5,
                'descripcion' => 'Descripción actualizada',
            ])
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertDatabaseHas('ods_entidad', ['id' => $this->ods->id, 'descripcion' => 'Descripción actualizada']);
    }

    // ── 5. Eliminar (borrado suave) ─────────────────────────────────────────────
    public function test_operativo_puede_eliminar_su_ods(): void
    {
        $this->actingAs($this->operativo)
            ->delete(route('planificacion.ods.destroy', $this->ods))
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertSoftDeleted('ods_entidad', ['id' => $this->ods->id]);
    }

    // ── 6. Validación: solo existen 17 ODS oficiales ────────────────────────────
    public function test_no_se_puede_crear_ods_con_numero_fuera_de_rango(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.ods.store'), [
                'numero' => 18,
                'descripcion' => 'Fuera del catálogo de 17 ODS',
            ])
            ->assertSessionHasErrors('numero');

        $this->assertDatabaseMissing('ods_entidad', ['numero' => 18]);
    }
}
