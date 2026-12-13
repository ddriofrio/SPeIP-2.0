@extends('layouts.app-simple')
@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
@endpush

@section('content')

@if ($resumen['es_superadmin'] ?? false)
    @php
        $estados = $resumen['seguimientos_por_estado'];
        $totalSeguimientos = array_sum($estados);
        $porcentaje = fn ($estado) => $totalSeguimientos > 0 ? ($estados[$estado] / $totalSeguimientos) * 100 : 0;
        $finAprobado = $porcentaje('aprobado');
        $finRevision = $finAprobado + $porcentaje('en_revision');
        $finObservado = $finRevision + $porcentaje('observado');
        $eventosModulo = $resumen['actividad_por_modulo'];
        $maxEventos = max(array_merge([1], array_column($eventosModulo, 'total')));
    @endphp

    <div class="dash-intro">
        <div>
            <h1>Dashboard nacional</h1>
            <p>Panorama general de la planificación pública en {{ $resumen['entidad_nombre'] }}.</p>
        </div>
        <span class="dash-scope">{{ $resumen['entidad_nombre'] }}</span>
    </div>

    <form class="dash-filters" method="GET" action="{{ route('dashboard') }}" aria-label="Filtros del dashboard nacional">
        <div class="dash-filter">
            <label for="filtro-tipo-entidad">Tipo de entidad</label>
            <select id="filtro-tipo-entidad" name="tipo_entidad">
                <option value="">Todos los tipos</option>
                @foreach ($resumen['tipos_entidad_filtro'] as $tipo)
                    <option value="{{ $tipo }}" @selected(($resumen['filtros']['tipo_entidad'] ?? '') === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>
        <div class="dash-filter">
            <label for="filtro-entidad">Entidad</label>
            <select id="filtro-entidad" name="entidad_id">
                <option value="">Todas las entidades</option>
                @foreach ($resumen['entidades_filtro'] as $entidad)
                    <option value="{{ $entidad->id }}" @selected((string) ($resumen['filtros']['entidad_id'] ?? '') === (string) $entidad->id)>{{ $entidad->razon_social }}</option>
                @endforeach
            </select>
        </div>
        <div class="dash-filter">
            <label for="filtro-modulo">Módulo de actividad</label>
            <select id="filtro-modulo" name="modulo">
                <option value="">Todos los módulos</option>
                @foreach ($resumen['modulos_filtro'] as $clave => $nombre)
                    <option value="{{ $clave }}" @selected(($resumen['filtros']['modulo'] ?? '') === $clave)>{{ $nombre }}</option>
                @endforeach
            </select>
        </div>
        <button class="dash-button" type="submit">Aplicar filtros</button>
        <a class="dash-reset" href="{{ route('dashboard') }}">Limpiar</a>
    </form>


    <!-- cards de dashboard -->


    <div class="dash-grid">
        <a class="dash-card primary" href="{{ route('superadmin.entidades.index') }}">
            <span class="dash-label">Entidades públicas</span>
            <strong class="dash-value">{{ number_format($resumen['total_entidades']) }}</strong>
            <span class="dash-note">Instituciones incluidas en este panorama</span>
            <span class="dash-more">Ver entidades →</span>
        </a>
        <a class="dash-card teal" href="{{ route('superadmin.usuarios.index') }}">
            <span class="dash-label">Personas</span>
            <strong class="dash-value">{{ number_format($resumen['usuarios_activos']) }}</strong>
            <span class="dash-note">Cuentas activas en las entidades consultadas</span>
            <span class="dash-more">Ver usuarios →</span>
        </a>
        <a class="dash-card gold" href="{{ route('planificacion.proyecto.index') }}">
            <span class="dash-label">Proyectos</span>
            <strong class="dash-value">{{ number_format($resumen['total_proyectos']) }}</strong>
            <span class="dash-note">{{ number_format($resumen['proyectos_activos']) }} proyectos activos</span>
            <span class="dash-more">Ver proyectos →</span>
        </a>
        <a class="dash-card green" href="{{ route('planificacion.meta.index') }}">
            <span class="dash-label">Metas institucionales</span>
            <strong class="dash-value">{{ number_format($resumen['total_metas']) }}</strong>
            <span class="dash-note">Avance promedio: {{ number_format($resumen['cumplimiento_metas'], 1) }}%</span>
            <div class="dash-progress" role="progressbar" aria-label="Avance promedio de metas" aria-valuenow="{{ $resumen['cumplimiento_metas'] }}" aria-valuemin="0" aria-valuemax="100"><span @style(['width' => $resumen['cumplimiento_metas'] . '%'])></span></div>
            <span class="dash-more">Ver metas →</span>
        </a>
        <a class="dash-card primary" href="{{ route('planificacion.indicador.index') }}">
            <span class="dash-label">Indicadores</span>
            <strong class="dash-value">{{ number_format($resumen['total_indicadores']) }}</strong>
            <span class="dash-note">Medidas asociadas a resultados y metas</span>
            <span class="dash-more">Ver indicadores →</span>
        </a>
        <a class="dash-card teal" href="{{ route('planificacion.plan.index') }}">
            <span class="dash-label">Alineaciones con ODS</span>
            <strong class="dash-value">{{ number_format($resumen['alineaciones_ods']) }}</strong>
            <span class="dash-note">Planes vinculados con objetivos de desarrollo sostenible</span>
            <span class="dash-more">Ver planes →</span>
        </a>
    </div>

    <div class="dash-panels">
        <section class="dash-panel" aria-labelledby="seguimientos-chart-title">
            <h2 id="seguimientos-chart-title">Estado de los seguimientos</h2>
            <p class="dash-panel-subtitle">Distribución de informes según su revisión.</p>
            <div class="dash-chart-content">
                <div class="dash-donut" role="img" aria-label="{{ $totalSeguimientos }} seguimientos: {{ $estados['aprobado'] }} aprobados, {{ $estados['en_revision'] }} en revisión, {{ $estados['observado'] }} observados y {{ $estados['sin_revisar'] }} sin revisar" @style([
                    '--approved' => $finAprobado . '%',
                    '--review-end' => $finRevision . '%',
                    '--observed-end' => $finObservado . '%',
                ])>
                    <div class="dash-donut-center"><strong>{{ number_format($totalSeguimientos) }}</strong>informes</div>
                </div>
                <div class="dash-legend">
                    <div class="dash-legend-item dash-legend-item--approved"><span>Aprobados</span><strong>{{ number_format($estados['aprobado']) }}</strong></div>
                    <div class="dash-legend-item dash-legend-item--review"><span>En revisión</span><strong>{{ number_format($estados['en_revision']) }}</strong></div>
                    <div class="dash-legend-item dash-legend-item--observed"><span>Observados</span><strong>{{ number_format($estados['observado']) }}</strong></div>
                    <div class="dash-legend-item dash-legend-item--pending"><span>Sin revisar</span><strong>{{ number_format($estados['sin_revisar']) }}</strong></div>
                </div>
            </div>
        </section>

        <section class="dash-panel" aria-labelledby="actividad-modulo-title">
            <h2 id="actividad-modulo-title">Actividad por módulo</h2>
            <p class="dash-panel-subtitle">Acciones registradas en la bitácora para los filtros seleccionados.</p>
            @if (count($eventosModulo))
                <div class="dash-bars" role="img" aria-label="Actividad registrada por módulo">
                    @foreach ($eventosModulo as $evento)
                        <div>
                            <div class="dash-bar-label">
                                <span>{{ $evento['nombre'] }}</span>
                                <strong>{{ number_format($evento['total']) }}</strong>
                            </div>
                            <div class="dash-bar-track"><span class="dash-bar-fill" @style(['width' => max(3, ($evento['total'] / $maxEventos) * 100) . '%'])></span></div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="dash-empty">No hay actividad registrada para estos filtros.</p>
            @endif
        </section>

        <section class="dash-panel" aria-labelledby="actividad-reciente-title">
            <h2 id="actividad-reciente-title">Actividad reciente</h2>
            @if ($resumen['actividad_reciente']->isNotEmpty())
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead><tr><th>Fecha</th><th>Persona</th><th>Entidad</th><th>Módulo</th><th>Acción</th></tr></thead>
                        <tbody>
                            @foreach ($resumen['actividad_reciente'] as $evento)
                                <tr>
                                    <td>{{ $evento->created_at?->format('d/m/Y H:i') }}</td>
                                    <td><strong>{{ $evento->usuario?->nombre_completo ?? 'Cuenta eliminada' }}</strong></td>
                                    <td>{{ $evento->entidad?->razon_social ?? 'Ámbito nacional' }}</td>
                                    <td><span class="dash-badge">{{ $resumen['modulos_filtro'][$evento->modulo] ?? ucfirst($evento->modulo) }}</span></td>
                                    <td>{{ ucfirst($evento->accion) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="dash-empty">No hay actividad reciente para estos filtros.</p>
            @endif
        </section>

        <section class="dash-panel" aria-labelledby="proyectos-recientes-title">
            <h2 id="proyectos-recientes-title">Proyectos recientes</h2>
            @if ($resumen['proyectos_recientes']->isNotEmpty())
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Proyecto</th>
                                <th>Entidad</th>
                                <th>Presupuesto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($resumen['proyectos_recientes'] as $proyecto)
                                <tr>
                                    <td><strong>{{ $proyecto->nombre }}</strong></td>
                                    <td>{{ $proyecto->user?->entidad?->razon_social ?? 'Sin entidad' }}</td>
                                    <td>${{ number_format((float) $proyecto->monto_total, 2) }}</td>
                                    <td><span class="dash-badge">{{ $proyecto->estado ? 'Activo' : 'Inactivo' }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="dash-empty">No hay proyectos registrados para estos filtros.</p>
            @endif
        </section>
    </div>
@else
    <div class="dash-intro">
        <div>
            <h1>Resumen de planificación</h1>
            <p>Indicadores de proyectos, metas y seguimiento en el ámbito que te corresponde.</p>
        </div>
        <span class="dash-scope">{{ $resumen['entidad_nombre'] }}</span>
    </div>

    <div class="dash-grid">
        <article class="dash-card primary">
            <span class="dash-label">Usuarios activos</span>
            <strong class="dash-value">{{ number_format($resumen['usuarios_activos']) }}</strong>
            <span class="dash-note">En esta entidad</span>
        </article>
        <article class="dash-card gold">
            <span class="dash-label">Proyectos</span>
            <strong class="dash-value">{{ number_format($resumen['total_proyectos']) }}</strong>
            <span class="dash-note">{{ number_format($resumen['proyectos_activos']) }} activos</span>
        </article>
        <article class="dash-card teal">
            <span class="dash-label">Metas</span>
            <strong class="dash-value">{{ number_format($resumen['total_metas']) }}</strong>
            <span class="dash-note">{{ number_format($resumen['cumplimiento_metas'], 1) }}% de avance promedio hacia su valor esperado</span>
            <div class="dash-progress" role="progressbar" aria-label="Avance promedio de metas" aria-valuenow="{{ $resumen['cumplimiento_metas'] }}" aria-valuemin="0" aria-valuemax="100"><span @style(['width' => $resumen['cumplimiento_metas'] . '%'])></span></div>
        </article>
        <article class="dash-card green">
            <span class="dash-label">Indicadores</span>
            <strong class="dash-value">{{ number_format($resumen['total_indicadores']) }}</strong>
            <span class="dash-note">Asociados a las metas registradas</span>
        </article>
        <article class="dash-card primary">
            <span class="dash-label">Alineaciones con ODS</span>
            <strong class="dash-value">{{ number_format($resumen['alineaciones_ods']) }}</strong>
            <span class="dash-note">Relaciones entre planes institucionales y ODS</span>
        </article>
    </div>

    <section class="dash-panel">
        <h2>Estado de los seguimientos</h2>
        <div class="dash-statuses">
            <div class="dash-status pending"><span>Sin revisar</span><strong>{{ number_format($resumen['seguimientos_por_estado']['sin_revisar']) }}</strong></div>
            <div class="dash-status review"><span>En revisión</span><strong>{{ number_format($resumen['seguimientos_por_estado']['en_revision']) }}</strong></div>
            <div class="dash-status observed"><span>Observados</span><strong>{{ number_format($resumen['seguimientos_por_estado']['observado']) }}</strong></div>
            <div class="dash-status approved"><span>Aprobados</span><strong>{{ number_format($resumen['seguimientos_por_estado']['aprobado']) }}</strong></div>
        </div>
    </section>
@endif
@endsection
