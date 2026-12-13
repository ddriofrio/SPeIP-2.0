@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Detalle de entidad')

@section('content')
<div class="entidad-show__header">
    <div>
        <a href="{{ route('superadmin.entidades.index') }}" class="entidad-show__back-link">← Volver</a>
        <h2 class="entidad-show__title">{{ $entidad->razon_social }}</h2>
        <p class="entidad-show__subtitle">RUC: {{ $entidad->ruc }} · {{ $entidad->tipo_entidad }}</p>
    </div>
    <div class="entidad-show__header-actions">
        <a href="{{ route('superadmin.entidades.edit', $entidad) }}" class="entidad-show__edit-button">
            Editar
        </a>
        @if(!$administrador)
            <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}" class="entidad-show__assign-button">
                Asignar administrador
            </a>
        @endif
    </div>
</div>

{{-- Datos de la entidad --}}
<div class="surface-panel entidad-show__panel entidad-show__panel--bottom">
    <h3 class="entidad-show__section-label">
        Datos de la entidad
    </h3>
    <div class="entidad-show__detail-grid">
        <div>
            <p class="section-label">Razón social</p>
            <p class="text-primary-title">{{ $entidad->razon_social }}</p>
        </div>
        <div>
            <p class="section-label">RUC</p>
            <p class="identifier-text">{{ $entidad->ruc }}</p>
        </div>
        <div>
            <p class="section-label">Tipo</p>
            <p class="text-primary-title">{{ $entidad->tipo_entidad }}</p>
        </div>
        <div>
            <p class="section-label">Correo institucional</p>
            <p class="text-primary-title">{{ $entidad->correo_institucional }}</p>
        </div>
        <div>
            <p class="section-label">Estado</p>
            @if($entidad->estado)
                <span class="status-badge-success--regular">
                    Activa
                </span>
            @else
                <span class="entidad-show__inactive-status">
                    Inactiva
                </span>
            @endif
        </div>
    </div>
</div>

{{-- Administrador --}}
<div class="surface-panel entidad-show__panel entidad-show__panel--bottom">
    <h3 class="entidad-show__section-label">
        Administrador de la entidad
    </h3>
    @if($administrador)
        <div class="entidad-show__detail-grid">
            <div>
                <p class="section-label">Nombre</p>
                <p class="text-primary-title">{{ $administrador->nombre_completo }}</p>
            </div>
            <div>
                <p class="section-label">Cédula</p>
                <p class="identifier-text">{{ $administrador->cedula }}</p>
            </div>
            <div>
                <p class="section-label">Correo</p>
                <p class="text-primary-title">{{ $administrador->email }}</p>
            </div>
            <div>
                <p class="section-label">Cargo</p>
                <p class="text-primary-title">{{ $administrador->cargo }}</p>
            </div>
        </div>
        <div class="entidad-show__administrator-actions">
            <a href="{{ route('superadmin.entidades.editAdmin', $entidad) }}"
                class="entidad-show__admin-edit-link">
                Editar administrador
            </a>
        </div>
    @else
        <div class="entidad-show__empty-admin">
            Esta entidad no tiene administrador asignado.
            <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}" class="entidad-show__assign-link">
                Asignar ahora
            </a>
        </div>
    @endif
</div>

{{-- Usuarios --}}
<div class="surface-panel entidad-show__panel entidad-show__section">
    <h3 class="entidad-show__section-label">
        Usuarios registrados ({{ $usuarios->count() }})
    </h3>
    @if($usuarios->count())
        <div class="entidad-show__table-scroll">
            <table class="table-base entidad-show__table">
                <thead>
                    <tr class="entidad-show__table-heading">
                        <th class="entidad-show__table-heading-cell">Nombre</th>
                        <th class="entidad-show__table-heading-cell">Correo</th>
                        <th class="entidad-show__table-heading-cell">Rol</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $u)
                        <tr class="entidad-show__table-row">
                            <td class="entidad-show__user-name">{{ $u->nombre_completo }}</td>
                            <td class="entidad-show__user-email">{{ $u->email }}</td>
                            <td class="entidad-show__role-cell">
                                <span class="entidad-show__role-badge">
                                    {{ ucwords(str_replace('_', ' ', $u->rol->nombre_rol)) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="entidad-show__empty-users">
            No hay usuarios registrados en esta entidad.
        </p>
    @endif
</div>
@endsection
