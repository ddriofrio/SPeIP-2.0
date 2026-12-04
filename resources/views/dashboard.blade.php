@extends('layouts.app-simple')
@section('title', 'Dashboard')

@section('content')
<style>
    .dash-intro{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.25rem}
    .dash-intro h1{font-size:1.45rem;color:#1A3A5C;margin-bottom:.35rem}
    .dash-intro p{color:#718096;font-size:.9rem}
    .dash-scope{display:inline-flex;align-items:center;gap:.45rem;padding:.45rem .75rem;border:1px solid #D8E3ED;border-radius:999px;background:#fff;color:#1A3A5C;font-size:.78rem;font-weight:700}
    .dash-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(205px,1fr));gap:1rem}
    .dash-card{position:relative;overflow:hidden;background:#fff;border:1px solid #E4EBF2;border-radius:14px;padding:1.1rem 1.15rem;box-shadow:0 4px 14px rgba(26,58,92,.06)}
    .dash-card::after{content:"";position:absolute;width:92px;height:92px;right:-33px;top:-36px;border-radius:50%;background:rgba(200,146,42,.09)}
    .dash-label{font-size:.72rem;font-weight:700;letter-spacing:.055em;text-transform:uppercase;color:#718096}
    .dash-value{display:block;margin:.6rem 0 .28rem;color:#1A3A5C;font-size:2rem;line-height:1;font-weight:800}
    .dash-note{font-size:.75rem;color:#718096}
    .dash-card.primary{border-top:4px solid #1A3A5C}
    .dash-card.gold{border-top:4px solid #C8922A}
    .dash-card.teal{border-top:4px solid #159A9C}
    .dash-card.green{border-top:4px solid #22A06B}
    .dash-progress{height:8px;margin-top:.9rem;background:#E8EEF4;border-radius:99px;overflow:hidden}
    .dash-progress span{display:block;height:100%;background:linear-gradient(90deg,#159A9C,#22A06B);border-radius:99px}
    .dash-panel{margin-top:1.25rem;background:#fff;border:1px solid #E4EBF2;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(26,58,92,.06)}
    .dash-panel h2{padding:1rem 1.15rem;color:#1A3A5C;font-size:1rem;border-bottom:1px solid #E8EEF4}
    .dash-statuses{display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:.8rem;padding:1rem 1.15rem}
    .dash-status{display:flex;justify-content:space-between;align-items:center;gap:.5rem;padding:.75rem .85rem;border-radius:10px;background:#F8FAFC;color:#334E68;font-size:.82rem}
    .dash-status strong{font-size:1.1rem;color:#1A3A5C}
    @media(max-width:620px){.dash-intro{display:block}.dash-scope{margin-top:.75rem}}
</style>

<div class="dash-intro">
    <div>
        <h1>Resumen de planificación</h1>
        <p>Indicadores de proyectos, metas y seguimiento en el ámbito que te corresponde.</p>
    </div>
    <span class="dash-scope">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 10-14 0c0 6.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
        {{ $resumen['entidad_nombre'] }}
    </span>
</div>

<div class="dash-grid">
    <article class="dash-card primary">
        <span class="dash-label">{{ $resumen['es_nacional'] ? 'Entidades registradas' : 'Usuarios activos' }}</span>
        <strong class="dash-value">{{ number_format($resumen['es_nacional'] ? $resumen['total_entidades'] : $resumen['usuarios_activos']) }}</strong>
        <span class="dash-note">{{ $resumen['es_nacional'] ? 'Con datos en el sistema' : 'En esta entidad' }}</span>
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
        <div class="dash-progress" role="progressbar" aria-label="Avance promedio de metas" aria-valuenow="{{ $resumen['cumplimiento_metas'] }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $resumen['cumplimiento_metas'] }}%"></span></div>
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
        <div class="dash-status"><span>Sin revisar</span><strong>{{ number_format($resumen['seguimientos_por_estado']['sin_revisar']) }}</strong></div>
        <div class="dash-status"><span>En revisión</span><strong>{{ number_format($resumen['seguimientos_por_estado']['en_revision']) }}</strong></div>
        <div class="dash-status"><span>Observados</span><strong>{{ number_format($resumen['seguimientos_por_estado']['observado']) }}</strong></div>
        <div class="dash-status"><span>Aprobados</span><strong>{{ number_format($resumen['seguimientos_por_estado']['aprobado']) }}</strong></div>
    </div>
</section>
@endsection
