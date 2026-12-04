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
            ->assertSee('Resumen de planificación')
            ->assertSee('Todas las entidades')
            ->assertSee('Entidades registradas')
            ->assertSee('Alineaciones con ODS');

        $resumen = $respuesta->viewData('resumen');
        $this->assertTrue($resumen['es_nacional']);
        $this->assertSame(Entidad::count(), $resumen['total_entidades']);
        $this->assertSame(Proyecto::count(), $resumen['total_proyectos']);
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
