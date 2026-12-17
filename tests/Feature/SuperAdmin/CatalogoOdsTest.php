<?php

namespace Tests\Feature\SuperAdmin;

use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Rol;
use App\Models\User;
use Database\Seeders\CatalogoOdsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoOdsTest extends TestCase
{
    use RefreshDatabase;

    private User $superadmin;

    private User $operativo;

    protected function setUp(): void
    {
        parent::setUp();

        $superadminRole = Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        $operativoRole = Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);

        $this->superadmin = User::factory()->create([
            'rol_id' => $superadminRole->id,
            'must_change_password' => false,
        ]);

        $this->operativo = User::factory()->create([
            'rol_id' => $operativoRole->id,
            'must_change_password' => false,
        ]);
    }

    public function test_superadministrador_crea_agenda_ods_y_meta_desde_el_modulo(): void
    {
        $this->actingAs($this->superadmin)
            ->post(route('superadmin.catalogo-ods.agendas.store'), [
                'nombre' => 'Agenda de prueba',
                'anio_inicio' => 2025,
                'anio_fin' => 2030,
                'descripcion' => 'Agenda creada desde la interfaz.',
                'estado' => true,
            ])
            ->assertRedirect(route('superadmin.catalogo-ods.agendas.edit', AgendaOds::where('nombre', 'Agenda de prueba')->firstOrFail()));

        $agenda = AgendaOds::where('nombre', 'Agenda de prueba')->firstOrFail();

        $this->post(route('superadmin.catalogo-ods.objetivos.store', $agenda), [
            'numero' => 1,
            'nombre' => 'Fin de la pobreza',
            'descripcion' => 'Objetivo de prueba.',
            'estado' => true,
        ])->assertRedirect(route('superadmin.catalogo-ods.agendas.objetivos', $agenda));

        $objetivo = OdsCatalogo::where('agenda_id', $agenda->id)->firstOrFail();

        $this->post(route('superadmin.catalogo-ods.metas.store', [$agenda, $objetivo]), [
            'codigo' => '1.1',
            'descripcion' => 'Meta creada desde la interfaz.',
            'estado' => true,
        ])->assertRedirect(route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]));

        $this->assertDatabaseHas('ods_metas_catalogo', [
            'ods_catalogo_id' => $objetivo->id,
            'codigo' => '1.1',
            'descripcion' => 'Meta creada desde la interfaz.',
        ]);

        $this->put(route('superadmin.catalogo-ods.objetivos.update', [$agenda, $objetivo]), [
            'numero' => 1,
            'nombre' => 'Fin de la pobreza actualizado',
            'descripcion' => 'Objetivo editado.',
            'estado' => true,
        ])->assertRedirect(route('superadmin.catalogo-ods.agendas.objetivos', $agenda));

        $this->put(route('superadmin.catalogo-ods.metas.update', [$agenda, $objetivo, $objetivo->metas()->first()]), [
            'codigo' => '1.1',
            'descripcion' => 'Meta editada desde la interfaz.',
            'estado' => true,
        ])->assertRedirect(route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]));

        $this->assertDatabaseHas('ods_catalogo', [
            'id' => $objetivo->id,
            'nombre' => 'Fin de la pobreza actualizado',
        ]);
        $this->assertDatabaseHas('ods_metas_catalogo', [
            'ods_catalogo_id' => $objetivo->id,
            'codigo' => '1.1',
            'descripcion' => 'Meta editada desde la interfaz.',
        ]);
    }

    public function test_superadministrador_inhabilita_catalogo_y_conserva_sus_registros(): void
    {
        $this->actingAs($this->superadmin)
            ->post(route('superadmin.catalogo-ods.agendas.store'), [
                'nombre' => 'Agenda temporal',
                'anio_inicio' => 2025,
                'anio_fin' => 2030,
                'estado' => true,
            ]);

        $agenda = AgendaOds::where('nombre', 'Agenda temporal')->firstOrFail();

        $this->post(route('superadmin.catalogo-ods.objetivos.store', $agenda), [
            'numero' => 2,
            'nombre' => 'Hambre Cero',
            'estado' => true,
        ]);

        $objetivo = OdsCatalogo::where('agenda_id', $agenda->id)->firstOrFail();

        $this->post(route('superadmin.catalogo-ods.metas.store', [$agenda, $objetivo]), [
            'codigo' => '2.1',
            'descripcion' => 'Meta de prueba para borrar.',
            'estado' => true,
        ]);

        $meta = $objetivo->metas()->firstOrFail();

        $this->post(route('superadmin.catalogo-ods.metas.inhabilitar', [$agenda, $objetivo, $meta]))
            ->assertRedirect(route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]));
        $this->post(route('superadmin.catalogo-ods.objetivos.inhabilitar', [$agenda, $objetivo]))
            ->assertRedirect(route('superadmin.catalogo-ods.agendas.objetivos', $agenda));
        $this->post(route('superadmin.catalogo-ods.agendas.inhabilitar', $agenda))
            ->assertRedirect(route('superadmin.catalogo-ods.agendas.index'));

        $this->assertDatabaseHas('ods_metas_catalogo', ['id' => $meta->id, 'estado' => false]);
        $this->assertDatabaseHas('ods_catalogo', ['id' => $objetivo->id, 'estado' => false]);
        $this->assertDatabaseHas('ods_agendas', ['id' => $agenda->id, 'estado' => false]);
    }

    public function test_operativo_no_puede_administrar_el_catalogo_nacional(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('superadmin.catalogo-ods.agendas.index'))
            ->assertForbidden();
    }

    public function test_todos_los_roles_pueden_consultar_el_catalogo_sin_permisos_de_edicion(): void
    {
        $this->seed(CatalogoOdsSeeder::class);

        $usuarios = [$this->superadmin, $this->operativo];

        foreach (['administrador', 'revisor_institucional', 'auditor_interno'] as $nombreRol) {
            $rol = Rol::create(['nombre_rol' => $nombreRol, 'descripcion' => 'Test']);
            $usuarios[] = User::factory()->create([
                'rol_id' => $rol->id,
                'must_change_password' => false,
            ]);
        }

        foreach ($usuarios as $usuario) {
            $this->actingAs($usuario)
                ->get(route('planificacion.catalogo-ods.index'))
                ->assertOk()
                ->assertSee('Agenda 2030')
                ->assertSee('Trabajo Decente y Crecimiento Económico');
        }
    }
}
