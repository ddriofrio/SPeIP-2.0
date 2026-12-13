<?php

namespace Tests\Feature;

use App\Models\Entidad;
use App\Models\PlanInstitucional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_publica_muestra_estadisticas_agregadas_sin_datos_personales(): void
    {
        $this->seed();

        $respuesta = $this->get('/')
            ->assertOk()
            ->assertSee('Panorama nacional')
            ->assertSee('La planificación pública conecta prioridades y resultados')
            ->assertSee('Instituciones activas')
            ->assertSee('Usuarios activos')
            ->assertSee('Proyectos registrados')
            ->assertSee('Planes activos')
            ->assertSee('Secretaría Nacional de Planificación')
            ->assertSee('¿Qué hace la Secretaría?')
            ->assertSee('¿Por qué es importante?')
            ->assertSee('Una tarea compartida entre instituciones y territorios')
            ->assertSee('Ministerios e instituciones públicas')
            ->assertSee('Facebook · @PlanificacionEc')
            ->assertSee('Instagram · @PlanificacionEc')
            ->assertSee('X · @PlanificacionEc')
            ->assertSee('Volver al inicio')
            ->assertSee('Bienvenido al')
            ->assertSee('Sistema Institucional')
            ->assertDontSee('Información para una gestión pública más clara')
            ->assertDontSee('Conoce el proyecto')
            ->assertDontSee('Ver proyecto en GitHub')
            ->assertDontSee('Seguimiento nacional')
            ->assertDontSee('Seguimientos aprobados')
            ->assertDontSee('En revisión')
            ->assertDontSee('Sin revisar')
            ->assertDontSee('Observados')
            ->assertDontSee('Sin revisar')
            ->assertDontSee('superadmin@snp.ec')
            ->assertDontSee('administrador.mef@finanzas.gob.ec');

        $this->assertSame(1, substr_count($respuesta->getContent(), 'Acceder al sistema'));

        $estadisticas = $respuesta->viewData('estadisticas');
        $this->assertSame(Entidad::where('estado', true)->count(), $estadisticas['instituciones_activas']);
        $this->assertSame(User::where('estado', true)->count(), $estadisticas['usuarios_activos']);
        $this->assertSame(PlanInstitucional::where('estado', true)->count(), $estadisticas['planes_activos']);
        $this->assertArrayNotHasKey('alineaciones_ods', $estadisticas);
        $this->assertArrayNotHasKey('seguimientos_por_estado', $estadisticas);
        $this->assertArrayNotHasKey('seguimientos_aprobados', $estadisticas);
    }
}
