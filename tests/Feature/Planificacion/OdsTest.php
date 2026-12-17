<?php

namespace Tests\Feature\Planificacion;

use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use App\Models\Ods;
use App\Models\Rol;
use App\Models\User;
use Database\Seeders\CatalogoOdsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OdsTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Ods $ods;

    private OdsCatalogo $objetivoUno;

    private OdsCatalogo $objetivoCinco;

    private OdsMetaCatalogo $metaUnoUno;

    private OdsMetaCatalogo $metaCincoUno;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoOdsSeeder::class);

        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno', 'descripcion' => 'Test']);

        $this->operativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'must_change_password' => false,
        ]);

        $agenda = AgendaOds::where('nombre', 'Agenda 2030')->firstOrFail();
        $this->objetivoUno = OdsCatalogo::where('agenda_id', $agenda->id)->where('numero', 1)->firstOrFail();
        $this->objetivoCinco = OdsCatalogo::where('agenda_id', $agenda->id)->where('numero', 5)->firstOrFail();
        $this->metaUnoUno = OdsMetaCatalogo::where('ods_catalogo_id', $this->objetivoUno->id)->where('codigo', '1.1')->firstOrFail();
        $this->metaCincoUno = OdsMetaCatalogo::where('ods_catalogo_id', $this->objetivoCinco->id)->where('codigo', '5.1')->firstOrFail();

        $this->ods = Ods::create([
            'user_id' => $this->operativo->id,
            'ods_catalogo_id' => $this->objetivoCinco->id,
            'numero' => 5,
            'nombre' => $this->objetivoCinco->nombre,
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
                'ods_catalogo_id' => $this->objetivoUno->id,
                'metas_seleccionadas' => [$this->metaUnoUno->id],
                'descripcion' => 'Descripción de prueba',
            ])
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertDatabaseHas('ods_entidad', [
            'user_id' => $this->operativo->id,
            'ods_catalogo_id' => $this->objetivoUno->id,
            'numero' => 1,
            'nombre' => $this->objetivoUno->nombre,
        ]);

        $this->assertDatabaseHas('ods_meta', [
            'meta_catalogo_id' => $this->metaUnoUno->id,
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
                'ods_catalogo_id' => $this->objetivoCinco->id,
                'metas_seleccionadas' => [$this->metaCincoUno->id],
                'descripcion' => 'Descripción actualizada',
            ])
            ->assertRedirect(route('planificacion.ods.index'));

        $this->assertDatabaseHas('ods_entidad', ['id' => $this->ods->id, 'descripcion' => 'Descripción actualizada']);
    }

    public function test_edicion_conserva_un_ods_y_meta_ya_seleccionados_si_luego_se_inactivan(): void
    {
        $this->ods->metasSeleccionadas()->attach($this->metaCincoUno->id, [
            'codigo' => $this->metaCincoUno->codigo,
            'descripcion' => $this->metaCincoUno->descripcion,
        ]);
        $this->objetivoCinco->update(['estado' => false]);
        $this->metaCincoUno->update(['estado' => false]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.ods.update', $this->ods), [
                'ods_catalogo_id' => $this->objetivoCinco->id,
                'metas_seleccionadas' => [$this->metaCincoUno->id],
                'descripcion' => 'Registro histórico conservado',
            ])
            ->assertRedirect(route('planificacion.ods.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ods_entidad', [
            'id' => $this->ods->id,
            'ods_catalogo_id' => $this->objetivoCinco->id,
            'descripcion' => 'Registro histórico conservado',
        ]);
        $this->assertDatabaseHas('ods_meta', [
            'ods_id' => $this->ods->id,
            'meta_catalogo_id' => $this->metaCincoUno->id,
        ]);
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
    public function test_no_se_puede_seleccionar_un_ods_que_no_existe_en_el_catalogo(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.ods.store'), [
                'ods_catalogo_id' => 99999,
                'metas_seleccionadas' => [$this->metaUnoUno->id],
                'descripcion' => 'Objetivo inexistente',
            ])
            ->assertSessionHasErrors('ods_catalogo_id');

        $this->assertDatabaseMissing('ods_entidad', ['numero' => 18]);
    }

    public function test_no_se_puede_asociar_una_meta_de_otro_ods(): void
    {
        $this->actingAs($this->operativo)
            ->post(route('planificacion.ods.store'), [
                'ods_catalogo_id' => $this->objetivoUno->id,
                'metas_seleccionadas' => [$this->metaCincoUno->id],
                'descripcion' => 'Asociación inválida',
            ])
            ->assertSessionHasErrors('metas_seleccionadas.0');

        $this->assertDatabaseMissing('ods_entidad', [
            'user_id' => $this->operativo->id,
            'descripcion' => 'Asociación inválida',
        ]);
    }
}
