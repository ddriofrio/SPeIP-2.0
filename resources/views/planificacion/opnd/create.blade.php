@extends('layouts.app-simple')
@section('title', 'Nuevo Objetivo OPND')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/opnd.css') }}?v={{ filemtime(public_path('css/modules/opnd.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.opnd.index') }}" class="opnd-create__style-001">← Volver</a>
    <h2 class="opnd-create__style-002">Nuevo Objetivo del Plan Nacional</h2>
</div>

<div class="opnd-create__style-003">
    <form method="POST" action="{{ route('planificacion.opnd.store') }}">
        @csrf

        {{-- Input hidden para numero --}}
        <input type="hidden" name="numero" id="numero_hidden">

        <div class="opnd-create__style-004">

            {{-- Plan --}}
            <div>
                <label class="opnd-create__style-005">Plan institucional</label>
                <select name="plan_id"
                     class="opnd-create__style-006">
                    <option value="">-- Seleccione un plan --</option>
                    @foreach($planes as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                            {{ $plan->nombre }} ({{ $plan->anio_inicio }}-{{ $plan->anio_fin }})
                        </option>
                    @endforeach
                </select>
                @error('plan_id')<p class="opnd-create__style-007">{{ $message }}</p>@enderror
            </div>

            {{-- Eje --}}
            <div>
                <label class="opnd-create__style-005">Eje estratégico</label>
                <select name="eje" id="selector_eje" onchange="cargarObjetivos()"
                     class="opnd-create__style-006">
                    <option value="">-- Seleccione un eje --</option>
                    @foreach($ejes as $eje)
                        <option value="{{ $eje }}" {{ old('eje') === $eje ? 'selected' : '' }}>{{ $eje }}</option>
                    @endforeach
                </select>
                @error('eje')<p class="opnd-create__style-007">{{ $message }}</p>@enderror
            </div>

            {{-- Nombre del objetivo --}}
            <div>
                <label class="opnd-create__style-005">Objetivo del Plan Nacional</label>
                <select name="nombre" id="selector_nombre" onchange="actualizarNumero()"
                     class="opnd-create__style-006">
                    <option value="">-- Primero seleccione un eje --</option>
                </select>
                @error('nombre')<p class="opnd-create__style-007">{{ $message }}</p>@enderror
            </div>

            {{-- Descripción --}}
            <div>
                <label class="opnd-create__style-005">Descripción adaptada a tu entidad (opcional)</label>
                <textarea name="descripcion" rows="3"
                     class="opnd-create__style-008">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        <div class="opnd-create__style-009">
            <button type="submit"
                 class="opnd-create__style-010">
                Guardar objetivo
            </button>
            <a href="{{ route('planificacion.opnd.index') }}"
                class="opnd-create__style-011">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
function cargarObjetivos() {
    const eje = document.getElementById('selector_eje').value;
    const select = document.getElementById('selector_nombre');
    document.getElementById('numero_hidden').value = '';
    select.innerHTML = '<option value="">Cargando...</option>';

    if (!eje) {
        select.innerHTML = '<option value="">-- Primero seleccione un eje --</option>';
        return;
    }

    fetch(`/planificacion/opnd/por-eje/${encodeURIComponent(eje)}`)
        .then(r => r.json())
        .then(data => {
            select.innerHTML = '<option value="">-- Seleccione un objetivo --</option>';
            data.forEach(obj => {
                const option = document.createElement('option');
                option.value = obj.nombre;
                option.dataset.numero = obj.numero;
                option.textContent = `Objetivo ${obj.numero}: ${obj.nombre}`;
                select.appendChild(option);
            });
        });
}

function actualizarNumero() {
    const select = document.getElementById('selector_nombre');
    const selected = select.options[select.selectedIndex];
    document.getElementById('numero_hidden').value = selected.dataset.numero ?? '';
}
</script>
@endsection