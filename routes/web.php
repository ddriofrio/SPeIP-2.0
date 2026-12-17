<?php

use App\Http\Controllers\Admin\ReporteController as AdminReporteController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auditoria\BitacoraController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Planificacion\IndicadorController;
use App\Http\Controllers\Planificacion\MetaController;
use App\Http\Controllers\Planificacion\OdsController;
use App\Http\Controllers\Planificacion\OeiController;
use App\Http\Controllers\Planificacion\OpndController;
use App\Http\Controllers\Planificacion\PlanInstitucionalController;
use App\Http\Controllers\Planificacion\ProyectoController;
use App\Http\Controllers\Planificacion\ReporteController;
use App\Http\Controllers\Planificacion\SeguimientoPlanificacionController;
use App\Http\Controllers\SuperAdmin\CatalogoOdsController;
use App\Http\Controllers\SuperAdmin\EntidadController;
use App\Http\Controllers\SuperAdmin\ReporteController as SuperAdminReporteController;
use App\Http\Controllers\SuperAdmin\SuperAdminUsuarioController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

// ── Página de bienvenida ──────────────────────────────────────────────────────
Route::get('/', WelcomeController::class)->name('welcome');

// ── Auth generado por Breeze ──────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Cambio obligatorio de contraseña (primer login) ───────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/cambiar-contrasena', [ChangePasswordController::class, 'show'])
        ->name('password.change');
    Route::post('/cambiar-contrasena', [ChangePasswordController::class, 'update'])
        ->name('password.change.update');
});

// ── Rutas protegidas ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'must.change.password', 'bitacora'])->group(function () {

    Route::get('/dashboard', DashboardController::class)
        ->middleware('role:super_administrador,administrador,operativo,revisor_institucional,auditor_interno')
        ->name('dashboard');

    // ── SUPERADMIN ────────────────────────────────────────────
    Route::middleware('role:super_administrador')
        ->prefix('superadmin')
        ->name('superadmin.')
        ->group(function () {

            // Catálogo oficial de agendas, ODS y metas (administración nacional).
            Route::get('catalogos/ods/agendas', [CatalogoOdsController::class, 'index'])->name('catalogo-ods.agendas.index');
            Route::get('catalogos/ods/agendas/crear', [CatalogoOdsController::class, 'createAgenda'])->name('catalogo-ods.agendas.create');
            Route::post('catalogos/ods/agendas', [CatalogoOdsController::class, 'storeAgenda'])->name('catalogo-ods.agendas.store');
            Route::get('catalogos/ods/agendas/{agenda}', [CatalogoOdsController::class, 'showAgenda'])->name('catalogo-ods.agendas.show');
            Route::get('catalogos/ods/agendas/{agenda}/editar', [CatalogoOdsController::class, 'editAgenda'])->name('catalogo-ods.agendas.edit');
            Route::put('catalogos/ods/agendas/{agenda}', [CatalogoOdsController::class, 'updateAgenda'])->name('catalogo-ods.agendas.update');
            Route::get('catalogos/ods/agendas/{agenda}/inhabilitar', [CatalogoOdsController::class, 'inhabilitarAgendaForm'])->name('catalogo-ods.agendas.inhabilitarForm');
            Route::post('catalogos/ods/agendas/{agenda}/inhabilitar', [CatalogoOdsController::class, 'inhabilitarAgenda'])->name('catalogo-ods.agendas.inhabilitar');
            Route::post('catalogos/ods/agendas/{agenda}/activar', [CatalogoOdsController::class, 'activarAgenda'])->name('catalogo-ods.agendas.activar');

            Route::get('catalogos/ods/agendas/{agenda}/objetivos', [CatalogoOdsController::class, 'objetivos'])->name('catalogo-ods.agendas.objetivos');
            Route::post('catalogos/ods/agendas/{agenda}/objetivos', [CatalogoOdsController::class, 'storeObjetivo'])->name('catalogo-ods.objetivos.store');
            Route::put('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}', [CatalogoOdsController::class, 'updateObjetivo'])->name('catalogo-ods.objetivos.update');
            Route::post('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}/inhabilitar', [CatalogoOdsController::class, 'inhabilitarObjetivo'])->name('catalogo-ods.objetivos.inhabilitar');

            Route::get('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}/metas', [CatalogoOdsController::class, 'metas'])->name('catalogo-ods.objetivos.metas');
            Route::post('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}/metas', [CatalogoOdsController::class, 'storeMeta'])->name('catalogo-ods.metas.store');
            Route::put('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}/metas/{meta}', [CatalogoOdsController::class, 'updateMeta'])->name('catalogo-ods.metas.update');
            Route::post('catalogos/ods/agendas/{agenda}/objetivos/{objetivo}/metas/{meta}/inhabilitar', [CatalogoOdsController::class, 'inhabilitarMeta'])->name('catalogo-ods.metas.inhabilitar');

            Route::get('entidades', [EntidadController::class, 'index'])->name('entidades.index');
            Route::get('entidades/crear', [EntidadController::class, 'create'])->name('entidades.create');
            Route::post('entidades', [EntidadController::class, 'store'])->name('entidades.store');
            Route::get('entidades/{entidad}', [EntidadController::class, 'show'])->name('entidades.show');
            Route::get('entidades/{entidad}/editar', [EntidadController::class, 'edit'])->name('entidades.edit');
            Route::put('entidades/{entidad}', [EntidadController::class, 'update'])->name('entidades.update');
            Route::get('entidades/{entidad}/inhabilitar', [EntidadController::class, 'inhabilitarForm'])->name('entidades.inhabilitarForm');
            Route::post('entidades/{entidad}/inhabilitar', [EntidadController::class, 'inhabilitar'])->name('entidades.inhabilitar');
            Route::get('entidades/{entidad}/admin/crear', [EntidadController::class, 'crearAdmin'])->name('entidades.crearAdmin');
            Route::post('entidades/{entidad}/admin/crear', [EntidadController::class, 'storeAdmin'])->name('entidades.storeAdmin');
            Route::get('entidades/{entidad}/admin/editar', [EntidadController::class, 'editAdmin'])->name('entidades.editAdmin');
            Route::put('entidades/{entidad}/admin/editar', [EntidadController::class, 'updateAdmin'])->name('entidades.updateAdmin');
            Route::post('usuarios/{user}/resetear-password', [SuperAdminUsuarioController::class, 'resetPassword'])->name('usuarios.resetPassword');

            Route::get('usuarios', [SuperAdminUsuarioController::class, 'index'])->name('usuarios.index');
            Route::get('usuarios/{user}', [SuperAdminUsuarioController::class, 'show'])->name('usuarios.show');

            // REPORTES (Entidades + Usuarios de todo el sistema)
            Route::get('reportes', [SuperAdminReporteController::class, 'index'])->name('reportes.index');
            Route::get('reportes/descargar', [SuperAdminReporteController::class, 'descargar'])->name('reportes.descargar');
        });

    Route::middleware('role:super_administrador,auditor_interno')
        ->prefix('auditoria')
        ->name('auditoria.')
        ->group(function () {
            Route::get('bitacora', [BitacoraController::class, 'index'])->name('bitacora.index');
        });

    // ── ADMINISTRADOR DE ENTIDAD ──────────────────────────────
    Route::middleware('role:administrador')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
            Route::get('usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
            Route::post('usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
            Route::get('usuarios/{user}', [UsuarioController::class, 'show'])->name('usuarios.show');
            Route::get('usuarios/{user}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
            Route::put('usuarios/{user}', [UsuarioController::class, 'update'])->name('usuarios.update');
            Route::get('usuarios/{user}/inhabilitar', [UsuarioController::class, 'inhabilitarForm'])->name('usuarios.inhabilitarForm');
            Route::post('usuarios/{user}/inhabilitar', [UsuarioController::class, 'inhabilitar'])->name('usuarios.inhabilitar');

            // REPORTES (de toda la entidad)
            Route::get('reportes', [AdminReporteController::class, 'index'])->name('reportes.index');
            Route::get('reportes/descargar', [AdminReporteController::class, 'descargar'])->name('reportes.descargar');
        });

    // ── PLANIFICACIÓN (consulta por entidad; escritura solo operativo) ──
    Route::middleware('role:super_administrador,administrador,operativo,revisor_institucional,auditor_interno')
        ->prefix('planificacion')
        ->name('planificacion.')
        ->group(function () {

            // Catálogo nacional de consulta para todos los perfiles de planificación.
            Route::get('catalogo-ods', [CatalogoOdsController::class, 'consulta'])->name('catalogo-ods.index');

            // Plan Institucional
            Route::get('planes', [PlanInstitucionalController::class, 'index'])->name('plan.index');
            Route::get('planes/crear', [PlanInstitucionalController::class, 'create'])->name('plan.create')->middleware('role:operativo');
            Route::post('planes', [PlanInstitucionalController::class, 'store'])->name('plan.store')->middleware('role:operativo');
            Route::get('planes/{plan}', [PlanInstitucionalController::class, 'show'])->name('plan.show');
            Route::get('planes/{plan}/editar', [PlanInstitucionalController::class, 'edit'])->name('plan.edit')->middleware('role:operativo');
            Route::put('planes/{plan}', [PlanInstitucionalController::class, 'update'])->name('plan.update')->middleware('role:operativo');
            Route::get('planes/{plan}/inhabilitar', [PlanInstitucionalController::class, 'inhabilitarForm'])->name('plan.inhabilitarForm')->middleware('role:operativo');
            Route::delete('planes/{plan}', [PlanInstitucionalController::class, 'inhabilitar'])->name('plan.inhabilitar')->middleware('role:operativo');

            // OPND
            Route::get('opnd', [OpndController::class, 'index'])->name('opnd.index');
            Route::get('opnd/crear', [OpndController::class, 'create'])->name('opnd.create')->middleware('role:operativo');
            Route::post('opnd', [OpndController::class, 'store'])->name('opnd.store')->middleware('role:operativo');
            Route::get('opnd/por-eje/{eje}', [OpndController::class, 'porEje'])->name('opnd.porEje')->middleware('role:operativo');
            Route::get('opnd/{opnd}', [OpndController::class, 'show'])->name('opnd.show');
            Route::get('opnd/{opnd}/editar', [OpndController::class, 'edit'])->name('opnd.edit')->middleware('role:operativo');
            Route::put('opnd/{opnd}', [OpndController::class, 'update'])->name('opnd.update')->middleware('role:operativo');
            Route::delete('opnd/{opnd}', [OpndController::class, 'destroy'])->name('opnd.destroy')->middleware('role:operativo');

            // Proyecto
            Route::get('proyectos', [ProyectoController::class, 'index'])->name('proyecto.index');
            Route::get('proyectos/crear', [ProyectoController::class, 'create'])->name('proyecto.create')->middleware('role:operativo');
            Route::post('proyectos', [ProyectoController::class, 'store'])->name('proyecto.store')->middleware('role:operativo');
            Route::get('proyectos/{proyecto}', [ProyectoController::class, 'show'])->name('proyecto.show');
            Route::get('proyectos/{proyecto}/editar', [ProyectoController::class, 'edit'])->name('proyecto.edit')->middleware('role:operativo');
            Route::put('proyectos/{proyecto}', [ProyectoController::class, 'update'])->name('proyecto.update')->middleware('role:operativo');
            Route::get('proyectos/{proyecto}/inhabilitar', [ProyectoController::class, 'inhabilitarForm'])->name('proyecto.inhabilitarForm')->middleware('role:operativo');
            Route::delete('proyectos/{proyecto}', [ProyectoController::class, 'inhabilitar'])->name('proyecto.inhabilitar')->middleware('role:operativo');

            // OEI
            Route::get('oei', [OeiController::class, 'index'])->name('oei.index');
            Route::get('oei/crear', [OeiController::class, 'create'])->name('oei.create')->middleware('role:operativo');
            Route::post('oei', [OeiController::class, 'store'])->name('oei.store')->middleware('role:operativo');
            Route::get('oei/{oei}', [OeiController::class, 'show'])->name('oei.show');
            Route::get('oei/{oei}/editar', [OeiController::class, 'edit'])->name('oei.edit')->middleware('role:operativo');
            Route::put('oei/{oei}', [OeiController::class, 'update'])->name('oei.update')->middleware('role:operativo');
            Route::delete('oei/{oei}', [OeiController::class, 'destroy'])->name('oei.destroy')->middleware('role:operativo');

            // ODS
            Route::get('ods', [OdsController::class, 'index'])->name('ods.index');
            Route::get('ods/crear', [OdsController::class, 'create'])->name('ods.create')->middleware('role:operativo');
            Route::post('ods', [OdsController::class, 'store'])->name('ods.store')->middleware('role:operativo');
            Route::get('ods/{od}', [OdsController::class, 'show'])->name('ods.show');
            Route::get('ods/{od}/editar', [OdsController::class, 'edit'])->name('ods.edit')->middleware('role:operativo');
            Route::put('ods/{od}', [OdsController::class, 'update'])->name('ods.update')->middleware('role:operativo');
            Route::delete('ods/{od}', [OdsController::class, 'destroy'])->name('ods.destroy')->middleware('role:operativo');

            // INDICADOR
            Route::get('indicadores', [IndicadorController::class, 'index'])->name('indicador.index');
            Route::get('indicadores/crear', [IndicadorController::class, 'create'])->name('indicador.create')->middleware('role:operativo');
            Route::post('indicadores', [IndicadorController::class, 'store'])->name('indicador.store')->middleware('role:operativo');
            Route::get('indicadores/{indicador}', [IndicadorController::class, 'show'])->name('indicador.show');
            Route::get('indicadores/{indicador}/editar', [IndicadorController::class, 'edit'])->name('indicador.edit')->middleware('role:operativo');
            Route::put('indicadores/{indicador}', [IndicadorController::class, 'update'])->name('indicador.update')->middleware('role:operativo');
            Route::delete('indicadores/{indicador}', [IndicadorController::class, 'destroy'])->name('indicador.destroy')->middleware('role:operativo');

            // META
            Route::get('metas', [MetaController::class, 'index'])->name('meta.index');
            Route::get('metas/crear', [MetaController::class, 'create'])->name('meta.create')->middleware('role:operativo');
            Route::post('metas', [MetaController::class, 'store'])->name('meta.store')->middleware('role:operativo');
            Route::get('metas/{meta}', [MetaController::class, 'show'])->name('meta.show');
            Route::get('metas/{meta}/editar', [MetaController::class, 'edit'])->name('meta.edit')->middleware('role:operativo');
            Route::put('metas/{meta}', [MetaController::class, 'update'])->name('meta.update')->middleware('role:operativo');
            Route::post('metas/{meta}/valor', [MetaController::class, 'actualizarValor'])->name('meta.actualizarValor')->middleware('role:operativo');
            Route::delete('metas/{meta}', [MetaController::class, 'destroy'])->name('meta.destroy')->middleware('role:operativo');

            // REPORTES
            Route::get('reportes', [ReporteController::class, 'index'])
                ->name('reportes.index')->middleware('role:operativo,revisor_institucional,auditor_interno');
            Route::get('reportes/descargar', [ReporteController::class, 'descargar'])
                ->name('reportes.descargar')->middleware('role:operativo,revisor_institucional,auditor_interno');
        });

    // Seguimientos: consulta para administración, auditoría y revisión; CRUD del revisor institucional.
    Route::middleware('role:super_administrador,administrador,operativo,auditor_interno,revisor_institucional')
        ->prefix('planificacion')
        ->name('planificacion.')
        ->group(function () {
            Route::get('seguimientos', [SeguimientoPlanificacionController::class, 'index'])->name('seguimiento.index');
            Route::get('seguimientos/crear', [SeguimientoPlanificacionController::class, 'create'])
                ->name('seguimiento.create')->middleware('role:revisor_institucional');
            Route::post('seguimientos', [SeguimientoPlanificacionController::class, 'store'])
                ->name('seguimiento.store')->middleware('role:revisor_institucional');
            Route::get('seguimientos/{seguimiento}/editar', [SeguimientoPlanificacionController::class, 'edit'])
                ->name('seguimiento.edit')->middleware('role:revisor_institucional');
            Route::put('seguimientos/{seguimiento}', [SeguimientoPlanificacionController::class, 'update'])
                ->name('seguimiento.update')->middleware('role:revisor_institucional');
            Route::delete('seguimientos/{seguimiento}', [SeguimientoPlanificacionController::class, 'destroy'])
                ->name('seguimiento.destroy')->middleware('role:revisor_institucional');
            Route::get('seguimientos/{seguimiento}/imagenes/{indice}', [SeguimientoPlanificacionController::class, 'imagen'])
                ->whereNumber('indice')->name('seguimiento.imagen');
            Route::get('seguimientos/{seguimiento}', [SeguimientoPlanificacionController::class, 'show'])->name('seguimiento.show');
        });
});
