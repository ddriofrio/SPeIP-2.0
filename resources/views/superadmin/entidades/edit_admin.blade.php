@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Editar administrador')

@section('content')
<div class="mb-4">
    <a href="{{ route('superadmin.entidades.show', $entidad) }}" class="back-link">← Volver</a>
    <h2 class="page-title">Editar administrador</h2>
    <p class="text-muted-small">Entidad: {{ $entidad->razon_social }}</p>
</div>

<div class="surface-panel surface-panel--600">
    <form method="POST" action="{{ route('superadmin.entidades.updateAdmin', $entidad) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div>
                <label class="form-label">Cédula</label>
                <input type="text" name="cedula" value="{{ old('cedula', $admin->cedula) }}" maxlength="10"
                     class="form-control">
                @error('cedula')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Cargo</label>
                <input type="text" name="cargo" value="{{ old('cargo', $admin->cargo) }}"
                     class="form-control">
                @error('cargo')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres', $admin->nombres) }}"
                     class="form-control">
                @error('nombres')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos', $admin->apellidos) }}"
                     class="form-control">
                @error('apellidos')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">
                    Correo institucional
                </label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                    placeholder="{{ 'usuario@' . $entidad->dominio }}"
                     class="form-control">
                <p class="text-muted-small-offset">{{ 'Solo se acepta @' . $entidad->dominio }}</p>
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $admin->telefono) }}"
                     class="form-control">
            </div>

        </div>

        <div class="form-button-row">
            <button type="submit"
                 class="button-primary">
                Guardar cambios
            </button>
            <a href="{{ route('superadmin.entidades.show', $entidad) }}"
                class="button-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection