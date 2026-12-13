<?php

namespace Tests\Feature\Planificacion;

use App\Models\Entidad;
use App\Models\PlanInstitucional;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanInstitucionalTest extends TestCase
{
    use RefreshDatabase;

    private User $operativo;

    private Entidad $entidad;

    protected function setUp(): void
    {
        parent::setUp();
        Rol::create(['nombre_rol' => 'super_administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'administrador', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);
        Rol::create(['nombre_rol' => 'auditor_interno', 'descripcion' => 'Test']);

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
    }

    // ── 1. Listado carga correctamente ─────────────────────────────────────────
    public function test_operativo_puede_ver_lista_planes(): void
    {
        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.index'))
            ->assertStatus(200);
    }

    // ── 2. Crear y persistir ────────────────────────────────────────────────────
    public function test_operativo_puede_crear_plan(): void
    {
        $response = $this->actingAs($this->operativo)
            ->post(route('planificacion.plan.store'), [
                'nombre' => 'Plan Estratégico 2025-2029',
                'descripcion' => 'Plan de prueba',
                'mision' => 'Misión de prueba',
                'vision' => 'Visión de prueba',
                'anio_inicio' => 2025,
                'anio_fin' => 2029,
            ]);

        $response->assertRedirect(route('planificacion.plan.index'));
        $this->assertDatabaseHas('planes_institucionales', [
            'nombre' => 'Plan Estratégico 2025-2029',
            'user_id' => $this->operativo->id,
            'entidad_id' => $this->entidad->id,
        ]);
    }

    // ── 3. Ver detalle ──────────────────────────────────────────────────────────
    public function test_operativo_puede_ver_detalle_plan(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Test',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.show', $plan))
            ->assertStatus(200);
    }

    // ── 3b. No puede ver el plan de otra entidad (IDOR) ─────────────────────────
    public function test_operativo_no_puede_ver_plan_de_otra_entidad(): void
    {
        $otraEntidad = Entidad::create([
            'ruc' => '1760003770019',
            'razon_social' => 'Otra Entidad Test',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@otra.gob.ec',
            'estado' => true,
        ]);

        $otroOperativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $otraEntidad->id,
            'must_change_password' => false,
        ]);
        $otraEntidad->usuarios()->attach($otroOperativo->id, ['estado' => true]);

        $planAjeno = PlanInstitucional::create([
            'entidad_id' => $otraEntidad->id,
            'user_id' => $otroOperativo->id,
            'nombre' => 'Plan de otra entidad',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->get(route('planificacion.plan.show', $planAjeno))
            ->assertStatus(403);
    }

    public function test_administrador_ve_planes_de_su_entidad_creados_por_otros_operativos(): void
    {
        /** @var User $administrador */
        $administrador = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'administrador')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);
        $this->entidad->usuarios()->attach($administrador->id, ['estado' => true]);

        PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan de otro operativo',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($administrador)
            ->get(route('planificacion.plan.index'))
            ->assertOk()
            ->assertSee('Plan de otro operativo');
    }

    public function test_administrador_no_puede_filtrar_hacia_otra_entidad(): void
    {
        $otraEntidad = Entidad::create([
            'ruc' => '1760003770019',
            'razon_social' => 'Entidad Ajena',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@ajena.gob.ec',
            'estado' => true,
        ]);
        /** @var User $administrador */
        $administrador = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'administrador')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);
        $this->entidad->usuarios()->attach($administrador->id, ['estado' => true]);
        $otroOperativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $otraEntidad->id,
            'must_change_password' => false,
        ]);

        PlanInstitucional::create([
            'entidad_id' => $otraEntidad->id,
            'user_id' => $otroOperativo->id,
            'nombre' => 'Plan privado de otra entidad',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($administrador)
            ->get(route('planificacion.plan.index', ['entidad_id' => $otraEntidad->id]))
            ->assertOk()
            ->assertDontSee('Plan privado de otra entidad');
    }

    public function test_superadministrador_ve_todas_las_entidades_y_puede_filtrar(): void
    {
        $otraEntidad = Entidad::create([
            'ruc' => '1760003770019',
            'razon_social' => 'Entidad Dos',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@dos.gob.ec',
            'estado' => true,
        ]);
        $otroOperativo = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'operativo')->first()->id,
            'entidad_id' => $otraEntidad->id,
            'must_change_password' => false,
        ]);
        $planGlobal = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan entidad uno',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);
        PlanInstitucional::create([
            'entidad_id' => $otraEntidad->id,
            'user_id' => $otroOperativo->id,
            'nombre' => 'Plan entidad dos',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);
        /** @var User $superadmin */
        $superadmin = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'super_administrador')->first()->id,
            'entidad_id' => null,
            'must_change_password' => false,
        ]);

        $this->actingAs($superadmin)
            ->get(route('planificacion.plan.index'))
            ->assertOk()
            ->assertSee('Plan entidad uno')
            ->assertSee('Plan entidad dos');

        $this->get(route('planificacion.plan.index', ['entidad_id' => $this->entidad->id]))
            ->assertOk()
            ->assertSee('Plan entidad uno')
            ->assertDontSee('Plan entidad dos');

        $this->get(route('planificacion.plan.show', $planGlobal))->assertOk();
    }

    public function test_administrador_y_superadministrador_solo_tienen_consulta_de_planificacion(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan solo lectura',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);
        /** @var User $administrador */
        $administrador = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'administrador')->first()->id,
            'entidad_id' => $this->entidad->id,
            'must_change_password' => false,
        ]);
        /** @var User $superadmin */
        $superadmin = User::factory()->create([
            'rol_id' => Rol::where('nombre_rol', 'super_administrador')->first()->id,
            'entidad_id' => null,
            'must_change_password' => false,
        ]);

        foreach ([$administrador, $superadmin] as $usuario) {
            $this->actingAs($usuario);
            $this->get(route('planificacion.plan.index'))
                ->assertOk()
                ->assertDontSee(route('planificacion.plan.create'))
                ->assertDontSee(route('planificacion.plan.edit', $plan));
            $this->get(route('planificacion.plan.show', $plan))
                ->assertOk()
                ->assertDontSee(route('planificacion.plan.edit', $plan))
                ->assertDontSee(route('planificacion.plan.inhabilitarForm', $plan));
            $this->get(route('planificacion.plan.create'))->assertForbidden();
            $this->get(route('planificacion.plan.edit', $plan))->assertForbidden();
            $this->put(route('planificacion.plan.update', $plan), [
                'nombre' => 'Cambio no permitido',
                'anio_inicio' => 2025,
                'anio_fin' => 2029,
            ])->assertForbidden();
        }

        $this->assertDatabaseHas('planes_institucionales', ['id' => $plan->id, 'nombre' => 'Plan solo lectura']);
    }

    // ── 4. Editar ───────────────────────────────────────────────────────────────
    public function test_operativo_puede_editar_su_plan(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan Original',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->put(route('planificacion.plan.update', $plan), [
                'nombre' => 'Plan Actualizado',
                'anio_inicio' => 2025,
                'anio_fin' => 2029,
            ]);

        $this->assertDatabaseHas('planes_institucionales', ['nombre' => 'Plan Actualizado']);
    }

    // ── 5. Inhabilitar (borrado suave) ──────────────────────────────────────────
    public function test_operativo_puede_inhabilitar_su_plan(): void
    {
        $plan = PlanInstitucional::create([
            'entidad_id' => $this->entidad->id,
            'user_id' => $this->operativo->id,
            'nombre' => 'Plan a inhabilitar',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $this->actingAs($this->operativo)
            ->delete(route('planificacion.plan.inhabilitar', $plan))
            ->assertRedirect(route('planificacion.plan.index'));

        $this->assertSoftDeleted('planes_institucionales', ['id' => $plan->id]);
    }
}
