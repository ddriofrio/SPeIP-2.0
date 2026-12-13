@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/usuario.css') }}?v={{ filemtime(public_path('css/modules/usuario.css')) }}">
@endpush

@section('title', 'Detalle de usuario')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.usuarios.index') }}" class="back-link">← Volver</a>
    <h2 class="page-title">{{ $user->nombre_completo }}</h2>
    <p class="text-muted-small">{{ ucwords(str_replace('_', ' ', $user->rol->nombre_rol)) }} · {{ $user->entidad->razon_social ?? '—' }}</p>
</div>

<div class="surface-panel surface-panel--narrow">
    <div class="form-grid">

        <div>
            <p class="section-label">Cédula</p>
            <p class="identifier-text">{{ $user->cedula }}</p>
        </div>

        <div>
            <p class="section-label">Cargo</p>
            <p class="text-primary-title">{{ $user->cargo }}</p>
        </div>

        <div>
            <p class="section-label">Nombres</p>
            <p class="text-primary-title">{{ $user->nombres }}</p>
        </div>

        <div>
            <p class="section-label">Apellidos</p>
            <p class="text-primary-title">{{ $user->apellidos }}</p>
        </div>

        <div>
            <p class="section-label">Correo</p>
            <p class="text-primary-title">{{ $user->email }}</p>
        </div>

        <div>
            <p class="section-label">Teléfono</p>
            <p class="text-primary-title">{{ $user->telefono ?? '—' }}</p>
        </div>

        <div>
            <p class="section-label">Rol</p>
            <span class="usuario-show__role-badge">
                {{ ucwords(str_replace('_', ' ', $user->rol->nombre_rol)) }}
            </span>
        </div>

        <div>
            <p class="section-label">Estado</p>
            @if($user->estado)
                <span class="status-badge-success--regular">Activo</span>
            @else
                <span class="usuario-show__inactive-badge">Inactivo</span>
            @endif
        </div>

    </div>

    <div class="usuario-show__actions">
        <a href="{{ route('admin.usuarios.edit', $user) }}"
            class="usuario-show__edit-button">
            Editar
        </a>
        <a href="{{ route('admin.usuarios.index') }}"
            class="usuario-show__back-link">
            Volver al listado
        </a>
    </div>
</div>
@endsection
