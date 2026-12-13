@extends('layouts.app-simple')
@section('title', 'Editar OEI')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/oei.css') }}?v={{ filemtime(public_path('css/modules/oei.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.oei.index') }}" class="oei-edit__style-001">← Volver</a>
    <h2 class="oei-edit__style-002">Editar OEI</h2>
</div>

<div class="oei-edit__style-003">
    <form method="POST" action="{{ route('planificacion.oei.update', $oei) }}">
        @csrf @method('PUT')
        <div class="oei-edit__style-004">

            <div>
                <label class="oei-edit__style-005">OPND</label>
                <select name="opnd_id"
                     class="oei-edit__style-006">
                    @foreach($opnds as $opnd)
                        <option value="{{ $opnd->id }}" {{ $oei->opnd_id == $opnd->id ? 'selected' : '' }}>
                            Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="oei-edit__style-005">Nombre del OEI</label>
                <input type="text" name="nombre" value="{{ old('nombre', $oei->nombre) }}"
                     class="oei-edit__style-007">
            </div>

            <div>
                <label class="oei-edit__style-005">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="oei-edit__style-007">{{ old('descripcion', $oei->descripcion) }}</textarea>
            </div>

        </div>

        <div class="oei-edit__style-008">
            <button type="submit"
                 class="oei-edit__style-009">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.oei.index') }}"
                class="oei-edit__style-010">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection