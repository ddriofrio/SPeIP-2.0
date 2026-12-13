@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Editar entidad')

@section('content')
<div class="mb-4">
    <a href="{{ route('superadmin.entidades.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
    <h2 class="text-lg font-bold text-[#1A3A5C] mt-1">Editar entidad</h2>
    <p class="text-xs text-gray-400">RUC: {{ $entidad->ruc }}</p>
</div>

<div class="surface-panel surface-panel--600">
    <form method="POST" action="{{ route('superadmin.entidades.update', $entidad) }}">
        @csrf
        @method('PUT')

        <div class="entidad-edit__form-stack">

            <div>
                <label class="form-label">
                    Razón social
                </label>
                <input type="text" name="razon_social" value="{{ old('razon_social', $entidad->razon_social) }}"
                     class="form-control">
                @error('razon_social')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">
                    Tipo de entidad
                </label>
                <select name="tipo_entidad"
                     class="form-control form-control--standard">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ $entidad->tipo_entidad === $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_entidad')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">
                    Correo institucional
                </label>
                <input type="email" name="correo_institucional" value="{{ old('correo_institucional', $entidad->correo_institucional) }}"
                     class="form-control">
                @error('correo_institucional')<p class="form-error">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="form-button-row">
            <button type="submit"
                 class="button-primary">
                Guardar cambios
            </button>
            <a href="{{ route('superadmin.entidades.index') }}"
                class="button-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
