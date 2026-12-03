<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Entidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadministrador_y_administrador_pueden_consultar_todos_los_modulos(): void
    {
        $this->seed();

        $rutas = [
            'planificacion.plan.index',
            'planificacion.opnd.index',
            'planificacion.oei.index',
            'planificacion.proyecto.index',
            'planificacion.meta.index',
            'planificacion.indicador.index',
            'planificacion.ods.index',
        ];
        $superadministrador = User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'super_administrador'))->firstOrFail();
        $administrador = User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'administrador'))
            ->where('username', 'administrador.mef')
            ->firstOrFail();
        $superadministrador->forceFill(['must_change_password' => false])->save();
        $administrador->forceFill(['must_change_password' => false])->save();

        foreach ([$superadministrador, $administrador] as $usuario) {
            foreach ($rutas as $ruta) {
                $this->actingAs($usuario)->get(route($ruta))->assertOk();
            }
        }
    }

    public function test_database_seeder_creates_planning_profiles_per_entity_and_is_idempotent(): void
    {
        $this->seed();

        $this->assertCount(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))->get());
        $this->assertCount(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'auditor_interno'))->get());
        $this->assertDatabaseHas('users', [
            'username' => 'revisor.mef',
            'entidad_id' => Entidad::where('ruc', '1760000900001')->value('id'),
            'must_change_password' => true,
        ]);

        $this->seed();

        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))->count());
        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'auditor_interno'))->count());
        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'operativo'))->count());
    }
}
