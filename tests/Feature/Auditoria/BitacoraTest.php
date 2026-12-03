<?php

namespace Tests\Feature\Auditoria;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BitacoraTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_las_solicitudes_autenticadas_y_muestra_el_acceso_de_auditoria(): void
    {
        $this->seed();
        $usuario = User::where('username', 'operativo.mef')->firstOrFail();
        $usuario->forceFill(['must_change_password' => false])->save();

        $this->actingAs($usuario)->get('/dashboard')->assertOk();

        $this->assertDatabaseHas('bitacora', [
            'usuario_id' => $usuario->id,
            'entidad_id' => $usuario->entidad_id,
            'modulo' => 'sistema',
            'accion' => 'consultar',
            'ruta' => 'dashboard',
            'codigo_respuesta' => 200,
        ]);

        $auditor = User::where('username', 'auditor.mef')->firstOrFail();
        $auditor->forceFill(['must_change_password' => false])->save();

        $this->actingAs($auditor)
            ->get(route('auditoria.bitacora.index'))
            ->assertOk()
            ->assertSee('Bitácora de auditoría')
            ->assertSee('dashboard')
            ->assertDontSee('name="entidad_id"', false);
    }

    public function test_auditor_solo_consulta_eventos_de_su_entidad_y_superadministrador_ve_todas(): void
    {
        $this->seed();
        $auditor = User::where('username', 'auditor.mef')->firstOrFail();
        $auditor->forceFill(['must_change_password' => false])->save();
        $otroAuditor = User::where('username', 'auditor.msp')->firstOrFail();

        Bitacora::create([
            'usuario_id' => $auditor->id,
            'entidad_id' => $auditor->entidad_id,
            'modulo' => 'proyecto',
            'accion' => 'actualizar',
            'metodo_http' => 'PUT',
            'ruta' => 'planificacion.proyecto.update',
            'url' => '/planificacion/proyectos/1',
            'codigo_respuesta' => 302,
        ]);
        Bitacora::create([
            'usuario_id' => $otroAuditor->id,
            'entidad_id' => $otroAuditor->entidad_id,
            'modulo' => 'meta',
            'accion' => 'eliminar',
            'metodo_http' => 'DELETE',
            'ruta' => 'planificacion.meta.destroy',
            'url' => '/planificacion/metas/1',
            'codigo_respuesta' => 302,
        ]);

        $this->actingAs($auditor)
            ->get(route('auditoria.bitacora.index'))
            ->assertOk()
            ->assertSee('planificacion.proyecto.update')
            ->assertDontSee('planificacion.meta.destroy');

        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $superadmin->forceFill(['must_change_password' => false])->save();

        $this->actingAs($superadmin)
            ->get(route('auditoria.bitacora.index'))
            ->assertOk()
            ->assertSee('planificacion.proyecto.update')
            ->assertSee('planificacion.meta.destroy')
            ->assertSee('Todas las entidades');
    }

    public function test_otros_roles_no_pueden_consultar_la_bitacora(): void
    {
        $this->seed();
        $operativo = User::where('username', 'operativo.mef')->firstOrFail();
        $operativo->forceFill(['must_change_password' => false])->save();

        $this->actingAs($operativo)
            ->get(route('auditoria.bitacora.index'))
            ->assertForbidden();
    }
}
