@extends('layouts.app-simple')
@section('title', 'Nuevo Proyecto')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/proyecto.css') }}?v={{ filemtime(public_path('css/modules/proyecto.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" class="proyecto-create__style-001">← Volver</a>
    <h2 class="proyecto-create__style-002">Nuevo Proyecto</h2>
    <p class="proyecto-create__style-003">El CUP se generará automáticamente al guardar.</p>
</div>

<div class="proyecto-create__style-004">
    <form method="POST" action="{{ route('planificacion.proyecto.store') }}">
        @csrf
        <div class="proyecto-create__style-005">

            <div class="proyecto-create__style-006">
                <label class="proyecto-create__style-007">
                    Objetivo Estratégico Institucional (OEI)
                </label>
                <select name="oei_id"
                     class="proyecto-create__style-008">
                    <option value="">-- Seleccione un OEI --</option>
                    @foreach($oeis as $oei)
                        <option value="{{ $oei->id }}" {{ old('oei_id') == $oei->id ? 'selected' : '' }}>
                            {{ Str::limit($oei->nombre, 70) }}
                            (Objetivo {{ $oei->opnd->numero ?? '—' }})
                        </option>
                    @endforeach
                </select>
                @error('oei_id')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div class="proyecto-create__style-006">
                <label class="proyecto-create__style-007">Nombre del proyecto</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                     class="proyecto-create__style-010">
                @error('nombre')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div class="proyecto-create__style-006">
                <label class="proyecto-create__style-007">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="proyecto-create__style-010">{{ old('descripcion') }}</textarea>
                @error('descripcion')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="proyecto-create__style-007">Tipo de proyecto</label>
                <select name="tipo_proyecto"
                     class="proyecto-create__style-008">
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $codigo => $label)
                        <option value="{{ $codigo }}" {{ old('tipo_proyecto') === $codigo ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_proyecto')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="proyecto-create__style-007">Monto total ($)</label>
                <input type="number" name="monto_total" value="{{ old('monto_total') }}" step="0.01" min="0"
                     class="proyecto-create__style-010">
                @error('monto_total')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="proyecto-create__style-007">Fecha de inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio') }}"
                     class="proyecto-create__style-010">
                @error('fecha_inicio')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="proyecto-create__style-007">Fecha de fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin') }}"
                     class="proyecto-create__style-010">
                @error('fecha_fin')<p class="proyecto-create__style-009">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="proyecto-create__style-011">
            <button type="submit"
                 class="proyecto-create__style-012">
                Guardar proyecto
            </button>
            <a href="{{ route('planificacion.proyecto.index') }}"
                class="proyecto-create__style-013">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection