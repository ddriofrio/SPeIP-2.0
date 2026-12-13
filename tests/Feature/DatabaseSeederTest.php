<?php

namespace Tests\Feature;

use App\Models\Entidad;
use App\Models\PlanInstitucional;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_admin_revisor_y_auditor_interno_pueden_consultar_planificacion(): void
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
        $revisor = User::where('username', 'revisor.mef')->firstOrFail();
        $revisor->forceFill(['must_change_password' => false])->save();
        $auditorInterno = User::where('username', 'auditor.mef')->firstOrFail();
        $auditorInterno->forceFill(['must_change_password' => false])->save();

        foreach ([$superadministrador, $administrador, $revisor, $auditorInterno] as $usuario) {
            foreach ($rutas as $ruta) {
                $this->actingAs($usuario)->get(route($ruta))->assertOk();
            }
        }

        $planEntidad = PlanInstitucional::where('entidad_id', $revisor->entidad_id)->firstOrFail();
        $planOtraEntidad = PlanInstitucional::where('entidad_id', '!=', $revisor->entidad_id)->firstOrFail();
        $this->actingAs($revisor)
            ->get(route('planificacion.plan.index'))
            ->assertSee($planEntidad->nombre)
            ->assertDontSee($planOtraEntidad->nombre);
        $this->get(route('planificacion.plan.show', $planOtraEntidad))->assertForbidden();

        foreach ([$revisor, $auditorInterno] as $usuario) {
            $this->actingAs($usuario)->get(route('planificacion.plan.create'))->assertForbidden();
        }
    }

    public function test_database_seeder_creates_planning_profiles_per_entity_and_is_idempotent(): void
    {
        $this->seed();

        $this->assertCount(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))->get());
        $this->assertCount(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'auditor_interno'))->get());
        $this->assertSame(4, SeguimientoPlanificacion::where('tipo_modulo', 'proyecto')->count());
        $this->assertSame(4, SeguimientoPlanificacion::where('tipo_modulo', 'meta')->count());
        $this->assertSame(16, SeguimientoPlanificacion::where('tipo_modulo', 'indicador')->count());
        $this->assertSame(24, SeguimientoPlanificacion::whereHas('usuario.rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))->count());
        $this->assertSame(0, SeguimientoPlanificacion::whereHas('usuario.rol', fn ($query) => $query->where('nombre_rol', 'operativo'))->count());
        $this->assertDatabaseHas('users', [
            'username' => 'revisor.mef',
            'entidad_id' => Entidad::where('ruc', '1760000900001')->value('id'),
            'must_change_password' => true,
        ]);

        $this->seed();

        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'revisor_institucional'))->count());
        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'auditor_interno'))->count());
        $this->assertSame(4, User::whereHas('rol', fn ($query) => $query->where('nombre_rol', 'operativo'))->count());
        $this->assertSame(24, SeguimientoPlanificacion::count());
    }
}
