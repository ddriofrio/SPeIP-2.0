@extends('layouts.app-simple')
@section('title', 'Editar Objetivo OPND')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/opnd.css') }}?v={{ filemtime(public_path('css/modules/opnd.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.opnd.index') }}" class="opnd-edit__style-001">← Volver</a>
    <h2 class="opnd-edit__style-002">Editar Objetivo del Plan Nacional</h2>
</div>

<div class="opnd-edit__style-003">
    <form method="POST" action="{{ route('planificacion.opnd.update', $opnd) }}">
        @csrf @method('PUT')

        <input type="hidden" name="numero" id="numero_hidden" value="{{ $opnd->numero }}">

        <div class="opnd-edit__style-004">

            <div>
                <label class="opnd-edit__style-005">Plan institucional</label>
                <select name="plan_id"
                     class="opnd-edit__style-006">
                    @foreach($planes as $plan)
                        <option value="{{ $plan->id }}" {{ $opnd->plan_id == $plan->id ? 'selected' : '' }}>
                            {{ $plan->nombre }} ({{ $plan->anio_inicio }}-{{ $plan->anio_fin }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="opnd-edit__style-005">Eje estratégico</label>
                <select name="eje" id="selector_eje" onchange="cargarObjetivos()"
                     class="opnd-edit__style-006">
                    @foreach($ejes as $eje)
                        <option value="{{ $eje }}" {{ $opnd->eje === $eje ? 'selected' : '' }}>{{ $eje }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="opnd-edit__style-005">Objetivo del Plan Nacional</label>
                <select name="nombre" id="selector_nombre" onchange="actualizarNumero()"
                     class="opnd-edit__style-006">
                    <option value="{{ $opnd->nombre }}" data-numero="{{ $opnd->numero }}" selected>
                        Objetivo {{ $opnd->numero }}: {{ $opnd->nombre }}
                    </option>
                </select>
            </div>

            <div>
                <label class="opnd-edit__style-005">Descripción adaptada a tu entidad</label>
                <textarea name="descripcion" rows="3"
                     class="opnd-edit__style-007">{{ old('descripcion', $opnd->descripcion) }}</textarea>
            </div>

        </div>

        <div class="opnd-edit__style-008">
            <button type="submit"
                 class="opnd-edit__style-009">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.opnd.index') }}"
                class="opnd-edit__style-010">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
function cargarObjetivos() {
    const eje = document.getElementById('selector_eje').value;
    const select = document.getElementById('selector_nombre');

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