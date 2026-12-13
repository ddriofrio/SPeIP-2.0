@extends('layouts.app-simple')
@section('title', 'Reportes')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/reportes.css') }}?v={{ filemtime(public_path('css/modules/reportes.css')) }}">
@endpush

@section('content')

<div class="reportes-index__style-001">
    <h2 class="reportes-index__style-002">Reportes</h2>
    <p class="reportes-index__style-003">Elige qué quieres reportar y descárgalo en PDF o Excel.</p>
</div>

<div class="reportes-index__style-004">
    <form method="GET" action="{{ route('planificacion.reportes.descargar') }}">

        <div class="reportes-index__style-005">
            <label class="reportes-index__style-006">
                ¿Qué quieres reportar?
            </label>
            <select name="modulo" id="modulo" onchange="actualizarRegistros()" required
                 class="reportes-index__style-007">
                <option value="general">Todos los módulos (reporte general)</option>
                @foreach($modulos as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div id="bloque_registro" class="reportes-index__style-001">
            <label class="reportes-index__style-006">
                Registro específico (opcional)
            </label>
            <select name="registro_id" id="registro_id"
                 class="reportes-index__style-007">
                <option value="">-- Todos los registros --</option>
            </select>
            <p class="reportes-index__style-008">
                Deja "Todos" para incluir todo el módulo, o elige un registro puntual.
            </p>
        </div>

        <div class="reportes-index__style-009">
            <button type="submit" name="formato" value="pdf"
                 class="reportes-index__style-010">
                Descargar PDF
            </button>
            <button type="submit" name="formato" value="excel"
                 class="reportes-index__style-011">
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
