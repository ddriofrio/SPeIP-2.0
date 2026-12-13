@extends('layouts.app-simple')
@section('title', 'Nuevo Indicador')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/indicador.css') }}?v={{ filemtime(public_path('css/modules/indicador.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.indicador.index') }}" class="indicador-create__style-001">← Volver</a>
    <h2 class="indicador-create__style-002">Nuevo Indicador</h2>
</div>

<div class="indicador-create__style-003">
    @if($metas->isEmpty())
        <p class="indicador-create__style-004">
            No tienes metas disponibles para asignar un indicador (todas tus metas ya tienen uno, o aún no has creado ninguna).
            <a href="{{ route('planificacion.meta.create') }}" class="indicador-create__style-005">Crear meta</a>
        </p>
    @else
    <form method="POST" action="{{ route('planificacion.indicador.store') }}">
        @csrf
        <div class="indicador-create__style-006">

            <div>
                <label class="indicador-create__style-007">Meta</label>
                <select name="meta_id"
                     class="indicador-create__style-008">
                    <option value="">-- Seleccione una meta --</option>
                    @foreach($metas as $meta)
                        <option value="{{ $meta->id }}" {{ old('meta_id', $metaSeleccionada) == $meta->id ? 'selected' : '' }}>
                            {{ $meta->nombre_meta }} ({{ $meta->oei->nombre }})
                        </option>
                    @endforeach
                </select>
                @error('meta_id')<p class="indicador-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="indicador-create__style-007">Nombre del indicador</label>
                <input type="text" name="nombre_indicador" value="{{ old('nombre_indicador') }}"
                     class="indicador-create__style-010">
                @error('nombre_indicador')<p class="indicador-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="indicador-create__style-007">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="indicador-create__style-010">{{ old('descripcion') }}</textarea>
            </div>

            <div>
                <label class="indicador-create__style-007">Tipo (patrón)</label>
                <select name="tipo_indicador"
                     class="indicador-create__style-008">
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ old('tipo_indicador') == $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                    @endforeach
                </select>
                @error('tipo_indicador')<p class="indicador-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="indicador-create__style-007">Unidad de medida</label>
                <input type="text" name="unidad_medida" value="{{ old('unidad_medida') }}" placeholder="Ej: Porcentaje, Número, Índice"
                     class="indicador-create__style-010">
                @error('unidad_medida')<p class="indicador-create__style-009">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="indicador-create__style-011">
            <button type="submit"
                 class="indicador-create__style-012">
                Guardar Indicador
            </button>
            <a href="{{ route('planificacion.indicador.index') }}"
                class="indicador-create__style-013">
                Cancelar
            </a>
        </div>
    </form>
    @endif
</div>
@endsection
