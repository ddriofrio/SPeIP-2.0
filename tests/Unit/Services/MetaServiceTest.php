<?php

namespace Tests\Unit\Services;

use App\Models\Entidad;
use App\Models\Oei;
use App\Models\Opnd;
use App\Models\PlanInstitucional;
use App\Models\Proyecto;
use App\Models\Rol;
use App\Models\User;
use App\Services\Planificacion\MetaService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaServiceTest extends TestCase
{
    use RefreshDatabase;

    private Proyecto $proyecto;

    private Oei $oei;

    protected function setUp(): void
    {
        parent::setUp();

        $rol = Rol::create(['nombre_rol' => 'operativo', 'descripcion' => 'Test']);

        $entidad = Entidad::create([
            'ruc' => '1760003770001',
            'razon_social' => 'Entidad Test',
            'tipo_entidad' => 'GAD',
            'correo_institucional' => 'info@test.gob.ec',
            'estado' => true,
        ]);

        $user = User::factory()->create([
            'rol_id' => $rol->id,
            'entidad_id' => $entidad->id,
            'must_change_password' => false,
        ]);

        $plan = PlanInstitucional::create([
            'entidad_id' => $entidad->id,
            'user_id' => $user->id,
            'nombre' => 'Plan Test',
            'anio_inicio' => 2025,
            'anio_fin' => 2029,
            'estado' => true,
        ]);

        $opnd = Opnd::create([
            'plan_id' => $plan->id,
            'user_id' => $user->id,
            'eje' => 'Social',
            'numero' => 1,
            'nombre' => 'Mejorar condiciones de vida',
            'estado' => true,
        ]);

        $this->oei = Oei::create([
            'opnd_id' => $opnd->id,
            'user_id' => $user->id,
            'nombre' => 'OEI Test',
            'estado' => true,
        ]);

        $this->proyecto = Proyecto::create([
            'oei_id' => $this->oei->id,
            'user_id' => $user->id,
            'cup' => 'CUP-2026-TST-001',
            'nombre' => 'Proyecto Test',
            'descripcion' => 'Descripción del proyecto de prueba',
            'tipo_proyecto' => 'PIP',
            'fecha_inicio' => '2026-01-01',
            'fecha_fin' => '2026-12-31',
            'monto_total' => 1000,
            'estado' => true,
        ]);
    }

    public function test_crear_deriva_el_oei_id_desde_el_proyecto(): void
    {
        $service = new MetaService;

        $meta = $service->crear([
            'proyecto_id' => $this->proyecto->id,
            'nombre_meta' => 'Meta de prueba',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 100,
        ]);

        $this->assertSame($this->oei->id, $meta->oei_id);
    }

    public function test_crear_lanza_excepcion_si_el_proyecto_no_existe(): void
    {
        $service = new MetaService;

        $this->expectException(ModelNotFoundException::class);

        $service->crear([
            'proyecto_id' => 999999,
            'nombre_meta' => 'Meta inválida',
            'linea_base' => 0,
            'valor_actual' => 0,
            'valor_esperado' => 100,
        ]);
    }
}
