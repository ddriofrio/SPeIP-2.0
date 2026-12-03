<?php

namespace Tests\Feature\Planificacion;

use App\Enums\EstadoSeguimiento;
use App\Enums\TipoModuloSeguimiento;
use App\Models\Entidad;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\Rol;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeguimientoPlanificacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_operativo_registra_y_consulta_el_historial_de_un_indicador(): void
    {
        [$usuario, $proyecto, $meta, $indicador] = $this->datosOperativosSembrados();

        $this->actingAs($usuario)
            ->get(route('planificacion.proyecto.show', $proyecto))
            ->assertOk()
            ->assertSee('Registrar avance');

        $this->get(route('planificacion.seguimiento.create', [
            'tipo_modulo' => 'indicador',
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'indicador_id' => $indicador->id,
        ]))->assertOk()->assertSee('Avance físico (%)');

        $response = $this->post(route('planificacion.seguimiento.store'), [
            'tipo_modulo' => 'indicador',
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'indicador_id' => $indicador->id,
            'avance_fisico' => 72.5,
            'fecha_seguimiento' => today()->toDateString(),
            'observaciones' => 'Avance reportado por el operativo.',
        ]);

        $seguimiento = SeguimientoPlanificacion::where('user_id', $usuario->id)->firstOrFail();
        $response->assertRedirect(route('planificacion.seguimiento.show', $seguimiento));
        $this->assertDatabaseHas('seguimientos_planificacion', [
            'id' => $seguimiento->id,
            'tipo_modulo' => 'indicador',
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'indicador_id' => $indicador->id,
            'avance_fisico' => 72.5,
            'estado_informe' => 'sin_revisar',
        ]);

        $this->get(route('planificacion.seguimiento.index'))->assertOk()->assertSee('72.50%');
        $this->get(route('planificacion.seguimiento.show', $seguimiento))
            ->assertOk()
            ->assertSee('Avance reportado por el operativo.');
    }

    public function test_operativo_no_registra_avances_fuera_de_rango_ni_en_proyectos_ajenos(): void
    {
        [$usuario, $proyecto] = $this->datosOperativosSembrados();
        $this->actingAs($usuario);

        $base = [
            'tipo_modulo' => 'proyecto',
            'proyecto_id' => $proyecto->id,
            'avance_fisico' => 110,
            'fecha_seguimiento' => today()->toDateString(),
        ];

        $this->post(route('planificacion.seguimiento.store'), $base)->assertSessionHasErrors('avance_fisico');

        $proyectoAjeno = Proyecto::where('user_id', '!=', $usuario->id)->firstOrFail();
        $base['proyecto_id'] = $proyectoAjeno->id;
        $base['avance_fisico'] = 50;

        $this->post(route('planificacion.seguimiento.store'), $base)->assertSessionHasErrors('proyecto_id');
        $this->assertDatabaseCount('seguimientos_planificacion', 0);
    }

    public function test_operativo_no_consulta_seguimientos_de_otro_usuario(): void
    {
        [$usuario, $proyecto] = $this->datosOperativosSembrados();
        $seguimiento = SeguimientoPlanificacion::create([
            'tipo_modulo' => TipoModuloSeguimiento::Proyecto,
            'proyecto_id' => $proyecto->id,
            'user_id' => $usuario->id,
            'avance_fisico' => 40,
            'fecha_seguimiento' => today()->toDateString(),
        ]);
        $otroOperativo = User::where('username', 'operativo.msp')->firstOrFail();
        $otroOperativo->forceFill(['must_change_password' => false])->save();

        $this->actingAs($otroOperativo)
            ->get(route('planificacion.seguimiento.show', $seguimiento))
            ->assertForbidden();
    }

    /** @return array{User, Proyecto, Meta, Indicador} */
    private function datosOperativosSembrados(): array
    {
        $this->seed();

        $usuario = User::where('username', 'operativo.mef')->firstOrFail();
        $usuario->forceFill(['must_change_password' => false])->save();
        $proyecto = Proyecto::where('user_id', $usuario->id)->firstOrFail();
        $meta = Meta::where('proyecto_id', $proyecto->id)->firstOrFail();
        $indicador = $meta->indicador()->firstOrFail();

        return [$usuario, $proyecto, $meta, $indicador];
    }

    public function test_persiste_un_avance_de_meta_con_su_historial_y_relaciones(): void
    {
        $rol = Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Gestiona la planificación']);
        $entidad = Entidad::create([
            'ruc' => '1760003770001',
            'razon_social' => 'Entidad de seguimiento',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@seguimiento.gob.ec',
            'estado' => true,
        ]);
        $usuario = User::factory()->create([
            'rol_id' => $rol->id,
            'entidad_id' => $entidad->id,
            'must_change_password' => false,
        ]);
        $plan = PlanInstitucional::create([
            'entidad_id' => $entidad->id,
            'user_id' => $usuario->id,
            'nombre' => 'Plan de seguimiento',
            'anio_inicio' => 2026,
            'anio_fin' => 2028,
            'estado' => true,
        ]);
        $opnd = Opnd::create([
            'plan_id' => $plan->id,
            'user_id' => $usuario->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Mejorar los servicios públicos',
            'estado' => true,
        ]);
        $oei = Oei::create([
            'opnd_id' => $opnd->id,
            'user_id' => $usuario->id,
            'nombre' => 'Mejorar la atención institucional',
            'estado' => true,
        ]);
        $proyecto = Proyecto::create([
            'oei_id' => $oei->id,
            'user_id' => $usuario->id,
            'cup' => 'CUP-2026-SEG-001',
            'nombre' => 'Proyecto para seguimiento',
            'descripcion' => 'Proyecto de prueba',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2026-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 1000,
            'estado' => true,
        ]);
        $meta = Meta::create([
            'proyecto_id' => $proyecto->id,
            'oei_id' => $oei->id,
            'nombre_meta' => 'Atenciones realizadas',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 100,
        ]);
        $indicador = Indicador::create([
            'meta_id' => $meta->id,
            'nombre_indicador' => 'Porcentaje de atenciones realizadas',
            'tipo_indicador' => 'Ascendente',
            'unidad_medida' => 'Porcentaje',
            'estado' => true,
        ]);

        $seguimiento = SeguimientoPlanificacion::create([
            'tipo_modulo' => TipoModuloSeguimiento::Meta,
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'user_id' => $usuario->id,
            'avance_fisico' => 62.5,
            'fecha_seguimiento' => '2026-12-01',
            'observaciones' => 'Avance registrado para el período.',
        ]);
        $seguimiento->refresh();

        $this->assertDatabaseHas('seguimientos_planificacion', [
            'id' => $seguimiento->id,
            'tipo_modulo' => 'meta',
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'user_id' => $usuario->id,
            'avance_fisico' => 62.5,
            'estado_informe' => 'sin_revisar',
        ]);
        $this->assertSame(TipoModuloSeguimiento::Meta, $seguimiento->tipo_modulo);
        $this->assertSame(EstadoSeguimiento::SinRevisar, $seguimiento->estado_informe);
        $this->assertSame('2026-12-01', $seguimiento->fecha_seguimiento->toDateString());
        $this->assertTrue($seguimiento->proyecto->is($proyecto));
        $this->assertTrue($seguimiento->meta->is($meta));
        $this->assertTrue($seguimiento->usuario->is($usuario));
        $this->assertTrue($proyecto->seguimientos->contains($seguimiento));
        $this->assertTrue($meta->seguimientos->contains($seguimiento));
        $this->assertTrue($usuario->seguimientosPlanificacion->contains($seguimiento));

        $seguimientoIndicador = SeguimientoPlanificacion::create([
            'tipo_modulo' => TipoModuloSeguimiento::Indicador,
            'proyecto_id' => $proyecto->id,
            'meta_id' => $meta->id,
            'indicador_id' => $indicador->id,
            'user_id' => $usuario->id,
            'avance_fisico' => 70,
            'fecha_seguimiento' => '2026-12-01',
        ]);

        $this->assertTrue($seguimientoIndicador->indicador->is($indicador));
        $this->assertTrue($indicador->seguimientos->contains($seguimientoIndicador));

        $seguimientoProyecto = SeguimientoPlanificacion::create([
            'tipo_modulo' => TipoModuloSeguimiento::Proyecto,
            'proyecto_id' => $proyecto->id,
            'user_id' => $usuario->id,
            'avance_fisico' => 55,
            'fecha_seguimiento' => '2026-12-01',
        ]);

        $this->assertNull($seguimientoProyecto->meta_id);
        $this->assertNull($seguimientoProyecto->indicador_id);
    }
}
