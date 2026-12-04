@extends('layouts.app-simple')
@section('title', 'Dashboard')

@section('content')
<style>
    .dash-intro{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.25rem}
    .dash-intro h1{font-size:1.45rem;color:#1A3A5C;margin-bottom:.35rem}
    .dash-intro p{color:#718096;font-size:.9rem}
    .dash-scope{display:inline-flex;align-items:center;gap:.45rem;padding:.45rem .75rem;border:1px solid #D8E3ED;border-radius:999px;background:#fff;color:#1A3A5C;font-size:.78rem;font-weight:700}
    .dash-filters{display:grid;grid-template-columns:repeat(3,minmax(150px,1fr)) auto auto;align-items:end;gap:.75rem;margin-bottom:1.15rem;padding:1rem;background:#fff;border:1px solid #E4EBF2;border-radius:14px;box-shadow:0 4px 14px rgba(26,58,92,.04)}
    .dash-filter label{display:block;margin-bottom:.35rem;color:#425B73;font-size:.7rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
    .dash-filter select{width:100%;min-height:40px;padding:.5rem .65rem;border:1px solid #D5E0E9;border-radius:8px;background:#fff;color:#243B53;font:inherit;font-size:.8rem}
    .dash-button,.dash-reset{display:inline-flex;justify-content:center;align-items:center;min-height:40px;padding:.55rem .85rem;border-radius:8px;font-size:.8rem;font-weight:700;text-decoration:none;cursor:pointer}
    .dash-button{border:1px solid #1A3A5C;background:#1A3A5C;color:#fff}.dash-button:hover{background:#122B46}
    .dash-reset{border:1px solid #D5E0E9;background:#fff;color:#425B73}
    .dash-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:1rem}
    .dash-card{position:relative;display:flex;min-height:160px;flex-direction:column;align-items:flex-start;overflow:hidden;padding:1.05rem 1.1rem;background:#fff;border:1px solid #E4EBF2;border-radius:14px;box-shadow:0 4px 14px rgba(26,58,92,.06);text-decoration:none;transition:transform .16s ease,box-shadow .16s ease}
    .dash-card[href]:hover{transform:translateY(-3px);box-shadow:0 9px 22px rgba(26,58,92,.11)}
    .dash-card::after{content:"";position:absolute;width:92px;height:92px;right:-33px;top:-36px;border-radius:50%;background:rgba(200,146,42,.09)}
    .dash-label{font-size:.7rem;font-weight:800;letter-spacing:.055em;text-transform:uppercase;color:#718096}
    .dash-value{display:block;margin:.62rem 0 .32rem;color:#1A3A5C;font-size:2rem;line-height:1;font-weight:800}
    .dash-note{font-size:.75rem;color:#718096;line-height:1.5}
    .dash-more{margin-top:auto;padding-top:.75rem;color:#137C8B;font-size:.72rem;font-weight:800}
    .dash-card.primary{border-top:4px solid #1A3A5C}.dash-card.gold{border-top:4px solid #C8922A}.dash-card.teal{border-top:4px solid #159A9C}.dash-card.green{border-top:4px solid #22A06B}
    .dash-progress{width:100%;height:7px;margin-top:.75rem;background:#E8EEF4;border-radius:99px;overflow:hidden}
    .dash-progress span{display:block;height:100%;background:linear-gradient(90deg,#159A9C,#22A06B);border-radius:99px}
    .dash-panels{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;margin-top:1.15rem}
    .dash-panel{min-width:0;background:#fff;border:1px solid #E4EBF2;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(26,58,92,.06)}
    .dash-panel h2{padding:1rem 1.1rem;color:#1A3A5C;font-size:.98rem;border-bottom:1px solid #E8EEF4}
    .dash-panel-subtitle{padding:0 1.1rem;margin-top:-.55rem;margin-bottom:.8rem;color:#718096;font-size:.74rem}
    .dash-chart-content{display:flex;align-items:center;justify-content:center;gap:1.25rem;min-height:210px;padding:1rem}
    .dash-donut{display:grid;place-items:center;width:148px;height:148px;flex:0 0 148px;border-radius:50%;background:conic-gradient(#22A06B 0 var(--approved),#C8922A var(--approved) var(--review-end),#D97706 var(--review-end) var(--observed-end),#9AA9B8 var(--observed-end) 100%);position:relative}
    .dash-donut::before{content:"";position:absolute;inset:17px;border-radius:50%;background:#fff}
    .dash-donut-center{position:relative;z-index:1;text-align:center;color:#718096;font-size:.68rem}
    .dash-donut-center strong{display:block;color:#1A3A5C;font-size:1.45rem}
    .dash-legend{display:grid;gap:.65rem;min-width:120px}
    .dash-legend-item{display:flex;justify-content:space-between;gap:.7rem;color:#425B73;font-size:.75rem}
    .dash-legend-item span:first-child::before{content:"";display:inline-block;width:8px;height:8px;margin-right:7px;border-radius:50%;background:var(--legend-color)}
    .dash-legend-item strong{color:#1A3A5C}
    .dash-bars{display:grid;gap:.85rem;padding:1.1rem}
    .dash-bar-label{display:flex;justify-content:space-between;gap:.5rem;margin-bottom:.35rem;color:#425B73;font-size:.72rem}
    .dash-bar-label strong{color:#1A3A5C}
    .dash-bar-track{height:9px;border-radius:99px;background:#EAF0F5;overflow:hidden}
    .dash-bar-fill{display:block;height:100%;min-width:3px;border-radius:99px;background:linear-gradient(90deg,#1A3A5C,#159A9C)}
    .dash-empty{padding:1.4rem;color:#718096;text-align:center;font-size:.8rem}
    .dash-full{grid-column:1/-1}
    .dash-table-wrap{overflow-x:auto}
    .dash-table{width:100%;border-collapse:collapse;min-width:650px}
    .dash-table th,.dash-table td{padding:.75rem 1rem;border-bottom:1px solid #EAF0F5;text-align:left;font-size:.76rem;vertical-align:middle}
    .dash-table th{color:#60758A;background:#F8FAFC;font-size:.67rem;letter-spacing:.04em;text-transform:uppercase}
    .dash-table td{color:#425B73}
    .dash-table td strong{color:#1A3A5C}
    .dash-badge{display:inline-block;padding:.25rem .5rem;border-radius:999px;background:#EAF4F8;color:#1A3A5C;font-size:.67rem;font-weight:800}
    .dash-statuses{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.8rem;padding:1rem 1.1rem}
    .dash-status{display:flex;justify-content:space-between;align-items:center;gap:.5rem;padding:.75rem .85rem;border-radius:10px;background:#F8FAFC;color:#334E68;font-size:.82rem}
    .dash-status strong{font-size:1.1rem;color:#1A3A5C}
    .dash-status.approved{border-left:3px solid #22A06B}.dash-status.review{border-left:3px solid #C8922A}.dash-status.observed{border-left:3px solid #D97706}.dash-status.pending{border-left:3px solid #9AA9B8}
    @media(max-width:900px){.dash-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.dash-panels{grid-template-columns:1fr}}
    @media(max-width:620px){.dash-intro{display:block}.dash-scope{margin-top:.75rem}.dash-filters{grid-template-columns:1fr}.dash-chart-content{flex-direction:column}.dash-legend{width:100%;max-width:220px}}
</style>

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

    <div class="dash-grid">
        <a class="dash-card primary" href="{{ route('superadmin.entidades.index') }}">
            <span class="dash-label">Entidades públicas</span>
            <strong class="dash-value">{{ number_format($resumen['total_entidades']) }}</strong>
            <span class="dash-note">Instituciones incluidas en este panorama</span>
            <span class="dash-more">Ver entidades →</span>
        </a>
        <a class="dash-card teal" href="{{ route('superadmin.usuarios.index') }}">
            <span class="dash-label">Personas usuarias</span>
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
                    <div class="dash-legend-item" style="--legend-color:#22A06B"><span>Aprobados</span><strong>{{ number_format($estados['aprobado']) }}</strong></div>
                    <div class="dash-legend-item" style="--legend-color:#C8922A"><span>En revisión</span><strong>{{ number_format($estados['en_revision']) }}</strong></div>
                    <div class="dash-legend-item" style="--legend-color:#D97706"><span>Observados</span><strong>{{ number_format($estados['observado']) }}</strong></div>
                    <div class="dash-legend-item" style="--legend-color:#9AA9B8"><span>Sin revisar</span><strong>{{ number_format($estados['sin_revisar']) }}</strong></div>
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
                            <div class="dash-bar-label"><span>{{ $evento['nombre'] }}</span><strong>{{ number_format($evento['total']) }}</strong></div>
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
                        <thead><tr><th>Proyecto</th><th>Entidad</th><th>Presupuesto</th><th>Estado</th></tr></thead>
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
