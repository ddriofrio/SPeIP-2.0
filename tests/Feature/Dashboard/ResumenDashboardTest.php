<?php

namespace Tests\Feature\Dashboard;

use App\Models\Entidad;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResumenDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadministrador_consulta_el_resumen_nacional(): void
    {
        $this->seed();
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();

        $respuesta = $this->actingAs($superadmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard nacional')
            ->assertSee('Todas las entidades')
            ->assertSee('Entidades públicas')
            ->assertSee('Alineaciones con ODS')
            ->assertSee('Estado de los seguimientos')
            ->assertSee('Actividad por módulo')
            ->assertSee('Actividad reciente')
            ->assertSee('Proyectos recientes')
            ->assertSee('filtro-entidad')
            ->assertSee('filtro-tipo-entidad')
            ->assertSee('filtro-modulo');

        $resumen = $respuesta->viewData('resumen');
        $this->assertTrue($resumen['es_nacional']);
        $this->assertSame(Entidad::count(), $resumen['total_entidades']);
        $this->assertSame(Proyecto::count(), $resumen['total_proyectos']);
    }

    public function test_superadministrador_filtra_el_dashboard_por_entidad_tipo_y_modulo(): void
    {
        $this->seed();
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();
        $entidad = Entidad::where('razon_social', 'Ministerio de Economía y Finanzas')->firstOrFail();

        $respuesta = $this->actingAs($superadmin)
            ->get(route('dashboard', [
                'entidad_id' => $entidad->id,
                'tipo_entidad' => $entidad->tipo_entidad,
                'modulo' => 'proyecto',
            ]))
            ->assertOk()
            ->assertSee($entidad->razon_social)
            ->assertSee('Proyectos recientes')
            ->assertSee('Actividad reciente');

        $resumen = $respuesta->viewData('resumen');

        $this->assertTrue($resumen['es_superadmin']);
        $this->assertFalse($resumen['es_nacional']);
        $this->assertSame(1, $resumen['total_entidades']);
        $this->assertSame($entidad->id, $resumen['filtros']['entidad_id']);
        $this->assertSame($entidad->tipo_entidad, $resumen['filtros']['tipo_entidad']);
        $this->assertSame('proyecto', $resumen['filtros']['modulo']);
        $this->assertNotEmpty($resumen['actividad_reciente']);
        $this->assertTrue($resumen['actividad_reciente']->every(fn ($evento) => $evento->modulo === 'proyecto'));
        $this->assertTrue($resumen['entidades_filtro']->contains('id', $entidad->id));
        $this->assertSame(
            Entidad::where('estado', true)->where('tipo_entidad', $entidad->tipo_entidad)->count(),
            $resumen['entidades_filtro']->count()
        );

        $seguimientosProyectoEntidad = SeguimientoPlanificacion::query()
            ->where('tipo_modulo', 'proyecto')
            ->whereHas('proyecto.user', fn ($query) => $query->where('entidad_id', $entidad->id))
            ->count();
        $this->assertSame($seguimientosProyectoEntidad, array_sum($resumen['seguimientos_por_estado']));
    }

    public function test_dashboard_no_falla_si_el_modulo_filtrado_no_tiene_actividad(): void
    {
        $this->seed();
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();

        $this->actingAs($superadmin)
            ->get(route('dashboard', ['modulo' => 'oei']))
            ->assertOk()
            ->assertSee('No hay actividad registrada para estos filtros.');
    }

    public function test_administrador_solo_consulta_los_indicadores_de_su_entidad(): void
    {
        $this->seed();
        $administrador = User::where('username', 'administrador.mef')->firstOrFail();
        $administrador->forceFill(['must_change_password' => false])->save();

        $respuesta = $this->actingAs($administrador)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ministerio de Economía y Finanzas')
            ->assertDontSee('Ministerio de Salud Pública');

        $resumen = $respuesta->viewData('resumen');
        $proyectosEntidad = Proyecto::query()
            ->whereHas('user', fn ($query) => $query->where('entidad_id', $administrador->entidad_id))
            ->count();

        $this->assertFalse($resumen['es_nacional']);
        $this->assertSame(1, $resumen['total_entidades']);
        $this->assertSame($proyectosEntidad, $resumen['total_proyectos']);
        $this->assertGreaterThan($resumen['total_proyectos'], Proyecto::count());
    }

    public function test_porcentajes_de_cumplimiento_y_estados_de_seguimiento_estan_acotados(): void
    {
        $this->seed();
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();

        $resumen = $this->actingAs($superadmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->viewData('resumen');

        $this->assertGreaterThanOrEqual(0, $resumen['cumplimiento_metas']);
        $this->assertLessThanOrEqual(100, $resumen['cumplimiento_metas']);
        $this->assertSame(
            ['sin_revisar', 'en_revision', 'observado', 'aprobado'],
            array_keys($resumen['seguimientos_por_estado'])
        );
    }
}
