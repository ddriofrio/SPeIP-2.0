@extends('layouts.app-simple')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
@endpush

@section('content')
    @php
        $estados = $resumen['seguimientos_por_estado'];
        $totalSeguimientos = $resumen['total_seguimientos'];
        $porcentajesEstado = $resumen['seguimientos_grafico'];
        $circunferenciaPastel = 2 * pi() * 50;
        $longitudAcumuladaPastel = 0;
        $porcionesPastel = [];

        foreach ($porcentajesEstado as $estado) {
            if ($estado['total'] === 0 || $totalSeguimientos === 0) {
                continue;
            }

            $longitudPorcion = ($estado['total'] / $totalSeguimientos) * $circunferenciaPastel;
            $porcionesPastel[] = [
                ...$estado,
                'trazo' => number_format($longitudPorcion, 3, '.', '') . ' ' . number_format($circunferenciaPastel, 3, '.', ''),
                'desfase' => number_format(-$longitudAcumuladaPastel, 3, '.', ''),
            ];
            $longitudAcumuladaPastel += $longitudPorcion;
        }

        $distribucionProyectos = $resumen['distribucion_proyectos'];
        $maxProyectosGrupo = max(array_merge([1], array_column($distribucionProyectos['items'], 'total')));
    @endphp

    @if ($resumen['es_superadmin'] ?? false)
        <div class="dash-intro">
            <div>
                <h1>Dashboard nacional</h1>
                <p>Panorama general de la planificación pública en {{ $resumen['entidad_nombre'] }}.</p>
            </div>
            <span class="dash-scope">{{ $resumen['entidad_nombre'] }}</span>
        </div>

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
                <div
                    class="dash-progress"
                    role="progressbar"
                    aria-label="Avance promedio de metas"
                    aria-valuenow="{{ $resumen['cumplimiento_metas'] }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <span @style(['width: ' . $resumen['cumplimiento_metas'] . '%' => true])></span>
                </div>
                <span class="dash-more">Ver metas →</span>
            </a>

            <a class="dash-card primary" href="{{ route('planificacion.indicador.index') }}">
                <span class="dash-label">Indicadores</span>
                <strong class="dash-value">{{ number_format($resumen['total_indicadores']) }}</strong>
                <span class="dash-note">Medidas asociadas a resultados y metas</span>
                <span class="dash-more">Ver indicadores →</span>
            </a>

            <a class="dash-card teal" href="{{ route('planificacion.plan.index') }}">
                <span class="dash-label">Planes institucionales activos</span>
                <strong class="dash-value">{{ number_format($resumen['planes_activos']) }}</strong>
                <span class="dash-note">Planes vigentes en las entidades del sistema</span>
                <span class="dash-more">Ver planes →</span>
            </a>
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
                <div class="dash-progress" role="progressbar" aria-label="Avance promedio de metas" aria-valuenow="{{ $resumen['cumplimiento_metas'] }}" aria-valuemin="0" aria-valuemax="100">
                    <span @style(['width: ' . $resumen['cumplimiento_metas'] . '%' => true])></span>
                </div>
            </article>

            <article class="dash-card green">
                <span class="dash-label">Indicadores</span>
                <strong class="dash-value">{{ number_format($resumen['total_indicadores']) }}</strong>
                <span class="dash-note">Asociados a las metas registradas</span>
            </article>

            <article class="dash-card primary">
                <span class="dash-label">Planes institucionales activos</span>
                <strong class="dash-value">{{ number_format($resumen['planes_activos']) }}</strong>
                <span class="dash-note">Planes vigentes en tu entidad</span>
            </article>
        </div>
    @endif

    <div class="dash-panels">
        <section class="dash-panel" aria-labelledby="seguimientos-chart-title">
            <h2 id="seguimientos-chart-title">Estado de los seguimientos</h2>
            <p class="dash-panel-subtitle">Distribución de {{ number_format($totalSeguimientos) }} informes, con cantidad y porcentaje por estado.</p>

            <div class="dash-chart-content">
                <svg
                    class="dash-pie"
                    role="img"
                    aria-label="{{ $totalSeguimientos }} seguimientos: {{ $estados['aprobado'] }} aprobados, {{ $estados['en_revision'] }} en revisión y {{ $estados['sin_revisar'] }} sin revisar"
                    viewBox="0 0 200 200"
                >
                    @if ($totalSeguimientos === 0)
                        <circle class="dash-pie__empty" cx="100" cy="100" r="50"></circle>
                    @else
                        @foreach ($porcionesPastel as $porcion)
                            <circle
                                class="dash-pie__slice dash-pie__slice--{{ $porcion['estado'] }}"
                                cx="100"
                                cy="100"
                                r="50"
                                stroke-dasharray="{{ $porcion['trazo'] }}"
                                stroke-dashoffset="{{ $porcion['desfase'] }}"
                                transform="rotate(-90 100 100)"
                            >
                                <title>{{ $porcion['nombre'] }}: {{ number_format($porcion['total']) }} ({{ number_format($porcion['porcentaje'], 1) }}%)</title>
                            </circle>
                        @endforeach
                    @endif
                </svg>

                <div class="dash-legend" aria-label="Detalle porcentual por estado">
                    @foreach ($porcentajesEstado as $estado)
                        <div class="dash-legend-item dash-legend-item--{{ $estado['estado'] }}">
                            <span>{{ $estado['nombre'] }}</span>
                            <strong>{{ number_format($estado['total']) }} <small>{{ number_format($estado['porcentaje'], 1) }}%</small></strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="dash-panel" aria-labelledby="proyectos-distribucion-title">
            <h2 id="proyectos-distribucion-title">{{ $distribucionProyectos['titulo'] }}</h2>
            <p class="dash-panel-subtitle">{{ $distribucionProyectos['descripcion'] }}</p>

            <div class="dash-project-chart-scroll" tabindex="0" aria-label="Gráfico de barras: {{ $distribucionProyectos['titulo'] }}">
                <div class="dash-project-chart" role="list">
                    @forelse ($distribucionProyectos['items'] as $grupo)
                        @php
                            $porcentajeGrupo = ($grupo['total'] / $maxProyectosGrupo) * 100;
                        @endphp

                        <div class="dash-project-column" role="listitem" title="{{ $grupo['nombre'] }}: {{ $grupo['total'] }} proyectos">
                            <p class="dash-project-column-value">{{ number_format($grupo['total']) }}</p>
                            <div class="dash-project-column-area">
                                <div
                                    class="dash-project-column-bar"
                                    role="progressbar"
                                    aria-label="{{ $grupo['nombre'] }}: {{ $grupo['total'] }} proyectos"
                                    aria-valuenow="{{ number_format($porcentajeGrupo, 1, '.', '') }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-valuetext="{{ $grupo['total'] }} proyectos"
                                    @style(['height: ' . max(3, $porcentajeGrupo) . '%' => true])
                                >
                                    <span></span>
                                </div>
                            </div>
                            <div class="dash-project-column-label">
                                <strong>{{ $grupo['nombre'] }}</strong>
                                @if ($grupo['detalle'])
                                    <small>{{ $grupo['detalle'] }}</small>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="dash-empty">No hay proyectos registrados para este alcance.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
