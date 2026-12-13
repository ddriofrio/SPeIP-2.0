@extends('layouts.app-simple')
@section('title', 'Nuevo OEI')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/oei.css') }}?v={{ filemtime(public_path('css/modules/oei.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.oei.index') }}" class="oei-create__style-001">← Volver</a>
    <h2 class="oei-create__style-002">Nuevo Objetivo Estratégico Institucional</h2>
</div>

<div class="oei-create__style-003">
    <form method="POST" action="{{ route('planificacion.oei.store') }}">
        @csrf
        <div class="oei-create__style-004">

            <div>
                <label class="oei-create__style-005">
                    Objetivo del Plan Nacional (OPND)
                </label>
                <select name="opnd_id"
                     class="oei-create__style-006">
                    <option value="">-- Seleccione un OPND --</option>
                    @foreach($opnds as $opnd)
                        <option value="{{ $opnd->id }}" {{ old('opnd_id') == $opnd->id ? 'selected' : '' }}>
                            Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
                            ({{ $opnd->plan->nombre ?? '' }})
                        </option>
                    @endforeach
                </select>
                @error('opnd_id')<p class="oei-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="oei-create__style-005">Nombre del OEI</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                     class="oei-create__style-008">
                @error('nombre')<p class="oei-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="oei-create__style-005">Descripción (opcional)</label>
                <textarea name="descripcion" rows="3"
                     class="oei-create__style-008">{{ old('descripcion') }}</textarea>
            </div>

        </div>

        <div class="oei-create__style-009">
            <button type="submit"
                 class="oei-create__style-010">
                Guardar OEI
            </button>
            <a href="{{ route('planificacion.oei.index') }}"
                class="oei-create__style-011">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection