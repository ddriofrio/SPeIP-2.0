@extends('layouts.app-simple')
@section('title', 'Editar Meta')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/meta.css') }}?v={{ filemtime(public_path('css/modules/meta.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.meta.index') }}" class="meta-edit__style-001">← Volver</a>
    <h2 class="meta-edit__style-002">Editar Meta</h2>
</div>

<div class="meta-edit__style-003">
    <form method="POST" action="{{ route('planificacion.meta.update', $meta) }}">
        @csrf @method('PUT')
        <div class="meta-edit__style-004">

            <div>
                <label class="meta-edit__style-005">Proyecto</label>
                <input type="text" value="{{ $meta->proyecto->nombre }}" readonly
                     class="meta-edit__style-006">
            </div>

            <div>
                <label class="meta-edit__style-005">OEI</label>
                <input type="text" value="{{ $meta->oei->nombre }}" readonly
                     class="meta-edit__style-006">
            </div>

            <div>
                <label class="meta-edit__style-005">Nombre de la meta</label>
                <input type="text" name="nombre_meta" value="{{ old('nombre_meta', $meta->nombre_meta) }}"
                     class="meta-edit__style-007">
                @error('nombre_meta')<p class="meta-edit__style-008">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="meta-edit__style-005">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="meta-edit__style-007">{{ old('descripcion', $meta->descripcion) }}</textarea>
            </div>

            <div class="meta-edit__style-009">
                <div>
                    <label class="meta-edit__style-005">Línea base</label>
                    <input type="number" step="0.01" name="linea_base" value="{{ old('linea_base', $meta->linea_base) }}"
                         class="meta-edit__style-007">
                    @error('linea_base')<p class="meta-edit__style-008">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="meta-edit__style-005">Valor actual</label>
                    <input type="number" step="0.01" name="valor_actual" value="{{ old('valor_actual', $meta->valor_actual) }}"
                         class="meta-edit__style-007">
                    @error('valor_actual')<p class="meta-edit__style-008">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="meta-edit__style-005">Valor esperado</label>
                    <input type="number" step="0.01" name="valor_esperado" value="{{ old('valor_esperado', $meta->valor_esperado) }}"
                         class="meta-edit__style-007">
                    @error('valor_esperado')<p class="meta-edit__style-008">{{ $message }}</p>@enderror
                </div>
            </div>

        </div>

        <div class="meta-edit__style-010">
            <button type="submit"
                 class="meta-edit__style-011">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.meta.index') }}"
                class="meta-edit__style-012">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
