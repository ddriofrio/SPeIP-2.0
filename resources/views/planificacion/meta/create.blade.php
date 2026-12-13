@extends('layouts.app-simple')
@section('title', 'Nueva Meta')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/meta.css') }}?v={{ filemtime(public_path('css/modules/meta.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.meta.index') }}" class="meta-create__style-001">← Volver</a>
    <h2 class="meta-create__style-002">Nueva Meta</h2>
</div>

<div class="meta-create__style-003">
    @if($proyectos->isEmpty())
        <p class="meta-create__style-004">
            No tienes proyectos disponibles para asignar una meta.
            <a href="{{ route('planificacion.proyecto.create') }}" class="meta-create__style-005">Crear proyecto</a>
        </p>
    @else
    <form method="POST" action="{{ route('planificacion.meta.store') }}">
        @csrf
        <div class="meta-create__style-006">

            <div>
                <label class="meta-create__style-007">Proyecto</label>
                <select name="proyecto_id"
                     class="meta-create__style-008">
                    <option value="">-- Seleccione un proyecto --</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" {{ old('proyecto_id') == $proyecto->id ? 'selected' : '' }}>
                            {{ $proyecto->nombre }} ({{ $proyecto->oei->nombre }})
                        </option>
                    @endforeach
                </select>
                <p class="meta-create__style-009">El OEI se asigna automáticamente según el proyecto elegido.</p>
                @error('proyecto_id')<p class="meta-create__style-010">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="meta-create__style-007">Nombre de la meta</label>
                <input type="text" name="nombre_meta" value="{{ old('nombre_meta') }}"
                     class="meta-create__style-011">
                @error('nombre_meta')<p class="meta-create__style-010">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="meta-create__style-007">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="meta-create__style-011">{{ old('descripcion') }}</textarea>
            </div>

            <div class="meta-create__style-012">
                <div>
                    <label class="meta-create__style-007">Línea base</label>
                    <input type="number" step="0.01" name="linea_base" value="{{ old('linea_base', 0) }}"
                         class="meta-create__style-011">
                    @error('linea_base')<p class="meta-create__style-010">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="meta-create__style-007">Valor actual</label>
                    <input type="number" step="0.01" name="valor_actual" value="{{ old('valor_actual', 0) }}"
                         class="meta-create__style-011">
                    @error('valor_actual')<p class="meta-create__style-010">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="meta-create__style-007">Valor esperado</label>
                    <input type="number" step="0.01" name="valor_esperado" value="{{ old('valor_esperado', 0) }}"
                         class="meta-create__style-011">
                    @error('valor_esperado')<p class="meta-create__style-010">{{ $message }}</p>@enderror
                </div>
            </div>

        </div>

        <div class="meta-create__style-013">
            <button type="submit"
                 class="meta-create__style-014">
                Guardar Meta
            </button>
            <a href="{{ route('planificacion.meta.index') }}"
                class="meta-create__style-015">
                Cancelar
            </a>
        </div>
    </form>
    @endif
</div>
@endsection
