@extends('layouts.app-simple')
@section('title', 'Nuevo ODS')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/ods.css') }}?v={{ filemtime(public_path('css/modules/ods.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.ods.index') }}" class="ods-create__style-001">← Volver</a>
    <h2 class="ods-create__style-002">Nuevo Objetivo de Desarrollo Sostenible</h2>
</div>

<div class="ods-create__style-003">
    <form method="POST" action="{{ route('planificacion.ods.store') }}">
        @csrf
        <div class="ods-create__style-004">

            <div>
                <label class="ods-create__style-005">Agenda y objetivo ODS</label>
                <select name="ods_catalogo_id" id="selector_ods" onchange="cargarObjetivo()"
                     class="ods-create__style-006">
                    <option value="">-- Seleccione un ODS --</option>
                    @foreach($catalogo as $objetivo)
                        <option value="{{ $objetivo->id }}" @selected(old('ods_catalogo_id') == $objetivo->id)>
                            {{ $objetivo->agenda?->nombre }} · ODS {{ $objetivo->numero }}: {{ $objetivo->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('ods_catalogo_id')<p class="ods-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="ods-create__style-005">Nombre del ODS</label>
                <input type="text" id="campo_nombre" value="{{ old('nombre') }}" readonly
                     class="ods-create__style-008">
            </div>

            <div>
                <label class="ods-create__style-005">Metas oficiales del ODS</label>
                <div id="lista_metas" class="ods-create__style-009"></div>
                @error('metas_seleccionadas')<p class="ods-create__style-007">{{ $message }}</p>@enderror
                @error('metas_seleccionadas.*')<p class="ods-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="ods-create__style-005">Descripción adaptada a tu entidad (opcional)</label>
                <textarea name="descripcion" rows="3"
                     class="ods-create__style-010">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        <div class="ods-create__style-011">
            <button type="submit"
                 class="ods-create__style-012">
                Guardar ODS
            </button>
            <a href="{{ route('planificacion.ods.index') }}"
                class="ods-create__style-013">
                Cancelar
            </a>
        </div>
    </form>
</div>

<div id="catalogo-data" data-catalogo='@json($catalogoDatos)'
     data-metas-seleccionadas='@json(old('metas_seleccionadas', []))' class="ods-create__style-014"></div>

<script>
    const el = document.getElementById('catalogo-data');
    const catalogo = JSON.parse(el.dataset.catalogo);
    const metasSeleccionadas = JSON.parse(el.dataset.metasSeleccionadas);

    function cargarObjetivo() {
        const objetivo = catalogo[document.getElementById('selector_ods').value];
        document.getElementById('campo_nombre').value = objetivo
            ? `${objetivo.agenda} · ODS ${objetivo.numero}: ${objetivo.nombre}`
            : '';
        cargarListaMetas(objetivo);
    }

    function cargarListaMetas(objetivo) {
        const metas = objetivo?.metas ?? {};
        const lista = document.getElementById('lista_metas');

        lista.innerHTML = '';
        const ids = Object.keys(metas);

        if (ids.length === 0) {
            lista.innerHTML = '<p class="ods-create__style-015">Seleccione primero un ODS.</p>';
            return;
        }

        ids.forEach(function (id) {
            const meta = metas[id];
            const label = document.createElement('label');
            label.className = 'ods-create__meta-option';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'metas_seleccionadas[]';
            checkbox.value = id;
            checkbox.id = 'meta_' + id;
            checkbox.checked = metasSeleccionadas.map(String).includes(String(id));

            const span = document.createElement('span');
            span.textContent = meta.codigo + ' — ' + meta.descripcion;

            label.appendChild(checkbox);
            label.appendChild(span);
            lista.appendChild(label);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        cargarObjetivo();
    });
</script>
@endsection
