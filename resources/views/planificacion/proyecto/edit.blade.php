@extends('layouts.app-simple')
@section('title', 'Editar Proyecto')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/proyecto.css') }}?v={{ filemtime(public_path('css/modules/proyecto.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" class="proyecto-edit__style-001">← Volver</a>
    <h2 class="proyecto-edit__style-002">Editar — {{ $proyecto->cup }}</h2>
</div>

<div class="proyecto-edit__style-003">
    <form method="POST" action="{{ route('planificacion.proyecto.update', $proyecto) }}">
        @csrf @method('PUT')
        <div class="proyecto-edit__style-004">

            <div class="proyecto-edit__style-005">
                <label class="proyecto-edit__style-006">OEI</label>
                <select name="oei_id"
                     class="proyecto-edit__style-007">
                    @foreach($oeis as $oei)
                        <option value="{{ $oei->id }}" {{ $proyecto->oei_id == $oei->id ? 'selected' : '' }}>
                            {{ Str::limit($oei->nombre, 70) }} (Objetivo {{ $oei->opnd->numero ?? '—' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="proyecto-edit__style-005">
                <label class="proyecto-edit__style-006">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $proyecto->nombre) }}"
                     class="proyecto-edit__style-008">
            </div>

            <div class="proyecto-edit__style-005">
                <label class="proyecto-edit__style-006">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="proyecto-edit__style-008">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
            </div>

            <div>
                <label class="proyecto-edit__style-006">Tipo</label>
                <select name="tipo_proyecto"
                     class="proyecto-edit__style-007">
                    @foreach($tipos as $codigo => $label)
                        <option value="{{ $codigo }}" {{ $proyecto->tipo_proyecto === $codigo ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="proyecto-edit__style-006">Monto ($)</label>
                <input type="number" name="monto_total" value="{{ old('monto_total', $proyecto->monto_total) }}" step="0.01" min="0"
                     class="proyecto-edit__style-008">
            </div>

            <div>
                <label class="proyecto-edit__style-006">Fecha inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $proyecto->fecha_inicio->format('Y-m-d')) }}"
                     class="proyecto-edit__style-008">
            </div>

            <div>
                <label class="proyecto-edit__style-006">Fecha fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $proyecto->fecha_fin->format('Y-m-d')) }}"
                     class="proyecto-edit__style-008">
            </div>

        </div>

        <div class="proyecto-edit__style-009">
            <button type="submit"
                 class="proyecto-edit__style-010">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.proyecto.index') }}"
                class="proyecto-edit__style-011">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection