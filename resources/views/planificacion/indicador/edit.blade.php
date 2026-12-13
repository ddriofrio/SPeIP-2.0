@extends('layouts.app-simple')
@section('title', 'Editar Indicador')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/indicador.css') }}?v={{ filemtime(public_path('css/modules/indicador.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.indicador.index') }}" class="indicador-edit__style-001">← Volver</a>
    <h2 class="indicador-edit__style-002">Editar Indicador</h2>
</div>

<div class="indicador-edit__style-003">
    <form method="POST" action="{{ route('planificacion.indicador.update', $indicador) }}">
        @csrf @method('PUT')
        <div class="indicador-edit__style-004">

            <div>
                <label class="indicador-edit__style-005">Meta</label>
                <input type="text" value="{{ $indicador->meta->nombre_meta }} ({{ $indicador->meta->oei->nombre }})" readonly
                     class="indicador-edit__style-006">
            </div>

            <div>
                <label class="indicador-edit__style-005">Nombre del indicador</label>
                <input type="text" name="nombre_indicador" value="{{ old('nombre_indicador', $indicador->nombre_indicador) }}"
                     class="indicador-edit__style-007">
                @error('nombre_indicador')<p class="indicador-edit__style-008">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="indicador-edit__style-005">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="indicador-edit__style-007">{{ old('descripcion', $indicador->descripcion) }}</textarea>
            </div>

            <div>
                <label class="indicador-edit__style-005">Tipo (patrón)</label>
                <select name="tipo_indicador"
                     class="indicador-edit__style-009">
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ old('tipo_indicador', $indicador->tipo_indicador) == $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                    @endforeach
                </select>
                @error('tipo_indicador')<p class="indicador-edit__style-008">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="indicador-edit__style-005">Unidad de medida</label>
                <input type="text" name="unidad_medida" value="{{ old('unidad_medida', $indicador->unidad_medida) }}"
                     class="indicador-edit__style-007">
                @error('unidad_medida')<p class="indicador-edit__style-008">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="indicador-edit__style-010">
            <button type="submit"
                 class="indicador-edit__style-011">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.indicador.index') }}"
                class="indicador-edit__style-012">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
