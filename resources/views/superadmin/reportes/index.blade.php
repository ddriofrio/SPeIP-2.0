@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/reportes.css') }}?v={{ filemtime(public_path('css/modules/reportes.css')) }}">
@endpush

@section('title', 'Reportes')

@section('content')

{{-- Encabezado del módulo de reportes --}}
<div class="page-heading compact">
    <div>
        <h2>Reportes</h2>
        <p>Elige qué quieres reportar y, si quieres, filtra por una entidad. Descárgalo en PDF o Excel.</p>
    </div>
</div>

<div class="surface-panel reportes-form__card">
    <form method="GET" action="{{ route('superadmin.reportes.descargar') }}">

        <div class="reportes-form__field">
            <label class="section-label--form">
                ¿Qué quieres reportar?
            </label>
            <select name="modulo" id="modulo" required
                 class="form-select form-select--large">
                <option value="general">Todos los módulos (reporte general)</option>
                @foreach($modulos as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="spacing-bottom-section">
            <label class="section-label--form">
                Entidad (opcional)
            </label>
            <select name="entidad_id" id="entidad_id"
                 class="form-select form-select--large">
                <option value="">-- Todas las entidades --</option>
                @foreach($entidades as $entidad)
                <option value="{{ $entidad['id'] }}">{{ $entidad['label'] }}</option>
                @endforeach
            </select>
            <p class="text-muted-small-offset--help">
                Deja "Todas" para incluir todo el sistema, o elige una entidad para ver solo lo suyo
                (en cualquier módulo: Entidades, Usuarios, Plan, OPND, OEI, Proyectos, Metas o Indicadores).
            </p>
        </div>

        <div class="report-download-actions">
            <button class="report-download-button pdf" type="submit" name="formato" value="pdf">
                Descargar PDF
            </button>
            <button class="report-download-button excel" type="submit" name="formato" value="excel">
                Descargar Excel
            </button>
        </div>
    </form>
</div>
@endsection
