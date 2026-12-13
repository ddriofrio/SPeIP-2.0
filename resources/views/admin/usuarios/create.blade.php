@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/usuario.css') }}?v={{ filemtime(public_path('css/modules/usuario.css')) }}">
@endpush

@section('title', 'Nuevo usuario')

@section('content')
<div class="mt-6 mb-4">
    <a href="{{ route('admin.usuarios.index') }}" class="back-link">← Volver</a>
    <h2 class="page-title">Registrar nuevo usuario</h2>
    <p class="text-muted-small">Entidad: <strong>{{ $entidad->razon_social }}</strong></p>
</div>

{{-- Aviso de dominio --}}
<div class="notice-info">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#1A3A5C" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p class="text-primary-small">
        El correo del usuario debe usar el dominio institucional:
        <strong>{{ '@' . $entidad->dominio }}</strong>
    </p>
</div>

<div class="surface-panel surface-panel--narrow">
    <form method="POST" action="{{ route('admin.usuarios.store') }}">
        @csrf

        <div class="form-grid">

            <div>
                <label class="form-label">Cédula</label>
                <input type="text" name="cedula" value="{{ old('cedula') }}" maxlength="10"
                     class="form-control">
                @error('cedula')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Rol</label>
                <select name="rol_id"
                     class="form-control form-control--standard">
                    <option value="">-- Seleccione --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $rol->nombre_rol)) }}
                        </option>
                    @endforeach
                </select>
                @error('rol_id')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres') }}"
                     class="form-control">
                @error('nombres')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos') }}"
                     class="form-control">
                @error('apellidos')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">
                    Correo institucional
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="usuario{{ '@' . $entidad->dominio }}"
                     class="form-control">
                <p class="text-muted-small-offset">Solo se acepta {{ '@' . $entidad->dominio }}</p>
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}"
                     class="form-control">
            </div>

            <div class="usuario-create__field--full">
                <label class="form-label">Cargo</label>
                <input type="text" name="cargo" value="{{ old('cargo') }}"
                     class="form-control">
                @error('cargo')<p class="form-error">{{ $message }}</p>@enderror
            </div>

        </div>

        <p class="text-muted-caption">Se generará una contraseña temporal automáticamente.</p>

        <div class="form-button-row form-button-row--compact">
            <button type="submit"
                 class="button-primary">
                Registrar usuario
            </button>
            <a href="{{ route('admin.usuarios.index') }}"
                class="button-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
