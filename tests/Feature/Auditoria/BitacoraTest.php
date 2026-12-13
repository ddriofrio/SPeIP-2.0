<?php

namespace Tests\Feature\Auditoria;

use App\Models\Bitacora;
use App\Models\User;
use Database\Seeders\BitacoraSeeder;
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

        $auditorInterno = User::where('username', 'auditor.mef')->firstOrFail();
        $auditorInterno->forceFill(['must_change_password' => false])->save();

        $this->actingAs($auditorInterno)
            ->get(route('auditoria.bitacora.index'))
            ->assertOk()
            ->assertSee('Bitácora de auditoría')
            ->assertSee('dashboard')
            ->assertDontSee('name="entidad_id"', false);
    }

    public function test_auditor_interno_solo_consulta_eventos_de_su_entidad_y_superadministrador_ve_todas(): void
    {
        $this->seed();
        $auditorInterno = User::where('username', 'auditor.mef')->firstOrFail();
        $auditorInterno->forceFill(['must_change_password' => false])->save();
        $otroAuditorInterno = User::where('username', 'auditor.msp')->firstOrFail();

        Bitacora::create([
            'usuario_id' => $auditorInterno->id,
            'entidad_id' => $auditorInterno->entidad_id,
            'modulo' => 'proyecto',
            'accion' => 'actualizar',
            'metodo_http' => 'PUT',
            'ruta' => 'planificacion.proyecto.update',
            'url' => '/planificacion/proyectos/1',
            'codigo_respuesta' => 302,
        ]);
        Bitacora::create([
            'usuario_id' => $otroAuditorInterno->id,
            'entidad_id' => $otroAuditorInterno->entidad_id,
            'modulo' => 'meta',
            'accion' => 'eliminar',
            'metodo_http' => 'DELETE',
            'ruta' => 'planificacion.meta.destroy',
            'url' => '/planificacion/metas/1',
            'codigo_respuesta' => 302,
        ]);

        $this->actingAs($auditorInterno)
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

    public function test_seeder_crea_eventos_de_ejemplo_y_no_los_duplica_al_repetirse(): void
    {
        $this->seed();

        $totalInicial = Bitacora::query()
            ->where('user_agent', 'like', 'SPeIP-SEED: bitacora%')
            ->count();

        $this->assertGreaterThan(0, $totalInicial);
        $this->assertDatabaseHas('bitacora', [
            'modulo' => 'autenticacion',
            'accion' => 'inicio de sesión',
            'ruta' => 'login',
        ]);
        $this->assertDatabaseHas('bitacora', [
            'modulo' => 'seguimiento',
            'accion' => 'consultar',
            'ruta' => 'planificacion.seguimiento.index',
        ]);

        $this->seed(BitacoraSeeder::class);

        $this->assertSame($totalInicial, Bitacora::query()
            ->where('user_agent', 'like', 'SPeIP-SEED: bitacora%')
            ->count());
    }
}
