<?php

namespace Tests\Feature\Dashboard;

use App\Models\Entidad;
use App\Models\Proyecto;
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
            ->assertSee('Planes institucionales activos')
            ->assertSee('Estado de los seguimientos')
            ->assertSee('Proyectos por entidad')
            ->assertSee('dash-project-chart')
            ->assertDontSee('Avance de metas en el tiempo')
            ->assertSee('porcentaje por estado')
            ->assertSee('dash-pie__slice--aprobado')
            ->assertSee('dash-pie__slice--en_revision')
            ->assertDontSee('Actividad por módulo')
            ->assertDontSee('Actividad reciente')
            ->assertDontSee('Proyectos recientes')
            ->assertDontSee('filtro-entidad')
            ->assertDontSee('filtro-tipo-entidad')
            ->assertDontSee('Aplicar filtros')
            ->assertDontSee('filtro-modulo');

        $resumen = $respuesta->viewData('resumen');
        $this->assertTrue($resumen['es_nacional']);
        $this->assertSame(Entidad::count(), $resumen['total_entidades']);
        $this->assertSame(Proyecto::count(), $resumen['total_proyectos']);
        $this->assertMatchesRegularExpression(
            '/class="dash-project-column-bar"[^>]*style="height:\s*[1-9][0-9]*(?:\.[0-9]+)?%;"/',
            $respuesta->getContent()
        );
        $this->assertSame(
            $resumen['total_proyectos'],
            array_sum(array_column($resumen['distribucion_proyectos']['items'], 'total'))
        );
        $totalesPorEntidad = array_column($resumen['distribucion_proyectos']['items'], 'total');
        $this->assertGreaterThan(min($totalesPorEntidad), max($totalesPorEntidad));
    }

    public function test_superadministrador_siempre_consulta_todo_el_sistema_sin_filtros(): void
    {
        $this->seed();
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();
        $entidad = Entidad::where('razon_social', 'Ministerio de Economía y Finanzas')->firstOrFail();

        $respuesta = $this->actingAs($superadmin)
            ->get(route('dashboard', [
                'entidad_id' => $entidad->id,
                'tipo_entidad' => $entidad->tipo_entidad,
            ]))
            ->assertOk()
            ->assertSee('Todas las entidades')
            ->assertDontSee('filtro-entidad')
            ->assertDontSee('filtro-tipo-entidad')
            ->assertDontSee('Aplicar filtros')
            ->assertSee('Proyectos por entidad')
            ->assertSee('dash-project-chart');

        $resumen = $respuesta->viewData('resumen');

        $this->assertTrue($resumen['es_superadmin']);
        $this->assertTrue($resumen['es_nacional']);
        $this->assertSame(Entidad::count(), $resumen['total_entidades']);
        $this->assertSame(Proyecto::count(), $resumen['total_proyectos']);
        $this->assertArrayNotHasKey('filtros', $resumen);
        $this->assertSame(
            $resumen['total_proyectos'],
            array_sum(array_column($resumen['distribucion_proyectos']['items'], 'total'))
        );
    }

    public function test_administrador_solo_consulta_los_indicadores_de_su_entidad(): void
    {
        $this->seed();
        $administrador = User::where('username', 'administrador.mef')->firstOrFail();
        $administrador->forceFill(['must_change_password' => false])->save();

        $respuesta = $this->actingAs($administrador)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Estado de los seguimientos')
            ->assertSee('Proyectos por tipo')
            ->assertSee('dash-project-chart')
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
        $this->assertSame(
            $resumen['total_proyectos'],
            array_sum(array_column($resumen['distribucion_proyectos']['items'], 'total'))
        );
        $this->assertNotEmpty($resumen['distribucion_proyectos']['items']);
    }

    public function test_usuarios_institucionales_tienen_dashboard_en_menu_y_solo_ven_su_entidad(): void
    {
        $this->seed();

        foreach (['operativo.mef', 'revisor.mef', 'auditor.mef'] as $username) {
            $usuario = User::where('username', $username)->firstOrFail();
            $usuario->forceFill(['must_change_password' => false])->save();

            $respuesta = $this->actingAs($usuario)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee(route('dashboard'))
                ->assertSee('Proyectos por tipo')
                ->assertSee('Ministerio de Economía y Finanzas')
                ->assertDontSee('Ministerio de Salud Pública')
                ->assertDontSee('filtro-entidad')
                ->assertDontSee('filtro-tipo-entidad')
                ->assertDontSee('Aplicar filtros');

            $resumen = $respuesta->viewData('resumen');
            $this->assertSame(3, $resumen['total_proyectos']);
            $this->assertSame(
                $resumen['total_proyectos'],
                array_sum(array_column($resumen['distribucion_proyectos']['items'], 'total'))
            );
        }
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
            ['aprobado', 'en_revision', 'sin_revisar'],
            array_keys($resumen['seguimientos_por_estado'])
        );
        $this->assertEqualsWithDelta(100.0, array_sum(array_column($resumen['seguimientos_grafico'], 'porcentaje')), 0.2);
        $this->assertSame($resumen['total_seguimientos'], array_sum(array_column($resumen['seguimientos_grafico'], 'total')));
    }
}
