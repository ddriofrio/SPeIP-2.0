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
        <p>Elige qué quieres reportar de tu entidad y descárgalo en PDF o Excel.</p>
    </div>
</div>

<div class="surface-panel reportes-form__card">
    <form method="GET" action="{{ route('admin.reportes.descargar') }}">

        <div class="reportes-form__field">
            <label class="section-label--form">
                ¿Qué quieres reportar?
            </label>
            <select name="modulo" id="modulo" onchange="actualizarRegistros()" required
                 class="form-select form-select--large">
                <option value="general">Todos los módulos (reporte general)</option>
                @foreach($modulos as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div id="bloque_registro" class="spacing-bottom-section">
            <label class="section-label--form">
                Registro específico (opcional)
            </label>
            <select name="registro_id" id="registro_id"
                 class="form-select form-select--large">
                <option value="">-- Todos los registros --</option>
            </select>
            <p class="text-muted-small-offset--help">
                Deja "Todos" para incluir todo el módulo, o elige un registro puntual.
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

<script>
    const registrosPorModulo = @json($registrosPorModulo);

    function actualizarRegistros() {
        const modulo = document.getElementById('modulo').value;
        const bloque = document.getElementById('bloque_registro');
        const select = document.getElementById('registro_id');

        if (modulo === 'general') {
            bloque.style.display = 'none';
            select.value = '';
            return;
        }

        bloque.style.display = 'block';
        const registros = registrosPorModulo[modulo] || [];

        select.innerHTML = '<option value="">-- Todos los registros --</option>' +
            registros.map(r => `<option value="${r.id}">${escapeHtml(r.label)}</option>`).join('');
    }

    function escapeHtml(texto) {
        const div = document.createElement('div');
        div.textContent = texto;
        return div.innerHTML;
    }

    document.addEventListener('DOMContentLoaded', actualizarRegistros);
</script>
@endsection
