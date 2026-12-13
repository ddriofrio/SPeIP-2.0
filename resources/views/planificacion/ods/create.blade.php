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
                <label class="ods-create__style-005">Número de ODS</label>
                <select name="numero" id="selector_numero" onchange="cargarNombre()"
                     class="ods-create__style-006">
                    <option value="">-- Seleccione un ODS --</option>
                    @foreach($catalogo as $numero => $nombre)
                        <option value="{{ $numero }}" {{ old('numero') == $numero ? 'selected' : '' }}>
                            ODS {{ $numero }}: {{ $nombre }}
                        </option>
                    @endforeach
                </select>
                @error('numero')<p class="ods-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="ods-create__style-005">Nombre del ODS</label>
                <input type="text" id="campo_nombre" value="{{ old('nombre') }}" readonly
                     class="ods-create__style-008">
            </div>

            <div>
                <label class="ods-create__style-005">
                    Metas del ODS (opcional, puedes elegir varias)
                </label>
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

<div id="catalogo-data" data-catalogo='@json($catalogo)' data-metas='@json($metasOds)'
     data-metas-seleccionadas='@json(old('metas_seleccionadas', []))' class="ods-create__style-014"></div>

<script>
    const el = document.getElementById('catalogo-data');
    const catalogo = JSON.parse(el.dataset.catalogo);
    const metasOds = JSON.parse(el.dataset.metas);
    const metasSeleccionadas = JSON.parse(el.dataset.metasSeleccionadas);

    function cargarNombre() {
        const numero = document.getElementById('selector_numero').value;
        document.getElementById('campo_nombre').value = catalogo[numero] ?? '';
        cargarListaMetas();
    }

    function cargarListaMetas() {
        const numero = document.getElementById('selector_numero').value;
        const metas = metasOds[numero] ?? {};
        const lista = document.getElementById('lista_metas');

        lista.innerHTML = '';
        const codigos = Object.keys(metas);

        if (codigos.length === 0) {
            lista.innerHTML = '<p class="ods-create__style-015">Seleccione primero un ODS.</p>';
            return;
        }

        codigos.forEach(function (codigo) {
            const id = 'meta_' + codigo.replace('.', '_');
            const label = document.createElement('label');
            label.style.cssText = 'display:flex;gap:0.5rem;align-items:flex-start;font-size:0.82rem;color:#374151;cursor:pointer;';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'metas_seleccionadas[]';
            checkbox.value = codigo;
            checkbox.id = id;
            checkbox.style.marginTop = '0.2rem';
            checkbox.checked = metasSeleccionadas.includes(codigo);

            const span = document.createElement('span');
            span.textContent = codigo + ' — ' + metas[codigo];

            label.appendChild(checkbox);
            label.appendChild(span);
            lista.appendChild(label);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        cargarNombre();
    });
</script>
@endsection