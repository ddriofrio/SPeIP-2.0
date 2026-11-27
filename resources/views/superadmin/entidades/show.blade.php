@extends('layouts.app-simple')
@section('title', 'Detalle de entidad')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <div>
        <a href="{{ route('superadmin.entidades.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
        <h2 class="text-lg font-bold text-[#1A3A5C] mt-1">{{ $entidad->razon_social }}</h2>
        <p class="text-xs text-gray-400">RUC: {{ $entidad->ruc }} · {{ $entidad->tipo_entidad }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('superadmin.entidades.edit', $entidad) }}"
           style="background:#C8922A;color:white;padding:0.4rem 1rem;border-radius:8px;font-size:0.8rem;font-weight:700;text-decoration:none;">
            Editar
        </a>
        @if(!$administrador)
            <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}"
               style="background:#1A3A5C;color:white;padding:0.4rem 1rem;border-radius:8px;font-size:0.8rem;font-weight:700;text-decoration:none;">
                Asignar administrador
            </a>
        @endif
    </div>
</div>

{{-- Datos de la entidad --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.75rem;">
        Datos de la entidad
    </h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Razón social</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $entidad->razon_social }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">RUC</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;font-family:monospace;">{{ $entidad->ruc }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Tipo</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $entidad->tipo_entidad }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Correo institucional</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $entidad->correo_institucional }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Estado</p>
            @if($entidad->estado)
                <span style="background:#F0FDF4;color:#166534;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                    Activa
                </span>
            @else
                <span style="background:#FEF2F2;color:#991B1B;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                    Inactiva
                </span>
            @endif
        </div>
    </div>
</div>

{{-- Administrador --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.75rem;">
        Administrador de la entidad
    </h3>
    @if($administrador)
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div>
                <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Nombre</p>
                <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $administrador->nombre_completo }}</p>
            </div>
            <div>
                <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Cédula</p>
                <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;font-family:monospace;">{{ $administrador->cedula }}</p>
            </div>
            <div>
                <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Correo</p>
                <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $administrador->email }}</p>
            </div>
            <div>
                <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Cargo</p>
                <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $administrador->cargo }}</p>
            </div>
        </div>
        <div style="margin-top:0.75rem;">
            <a href="{{ route('superadmin.entidades.editAdmin', $entidad) }}"
               style="font-size:0.8rem;color:#C8922A;text-decoration:underline;">
                Editar administrador
            </a>
        </div>
    @else
        <div style="text-align:center;padding:1rem;color:#718096;font-size:0.85rem;">
            Esta entidad no tiene administrador asignado.
            <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}"
               style="color:#1A3A5C;font-weight:700;text-decoration:underline;margin-left:0.5rem;">
                Asignar ahora
            </a>
        </div>
    @endif
</div>

{{-- Usuarios --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;">
    <h3 style="font-size:0.8rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.75rem;">
        Usuarios registrados ({{ $usuarios->count() }})
    </h3>
    @if($usuarios->count())
        <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
                    <th style="padding:0.5rem 0.75rem;text-align:left;color:#64748B;font-size:0.7rem;text-transform:uppercase;">Nombre</th>
                    <th style="padding:0.5rem 0.75rem;text-align:left;color:#64748B;font-size:0.7rem;text-transform:uppercase;">Correo</th>
                    <th style="padding:0.5rem 0.75rem;text-align:left;color:#64748B;font-size:0.7rem;text-transform:uppercase;">Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:0.5rem 0.75rem;font-weight:500;color:#1A3A5C;">{{ $u->nombre_completo }}</td>
                        <td style="padding:0.5rem 0.75rem;color:#64748B;">{{ $u->email }}</td>
                        <td style="padding:0.5rem 0.75rem;">
                            <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.15rem 0.5rem;border-radius:100px;">
                                {{ ucwords(str_replace('_', ' ', $u->rol->nombre_rol)) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color:#718096;font-size:0.85rem;text-align:center;padding:0.75rem;">
            No hay usuarios registrados en esta entidad.
        </p>
    @endif
</div>
@endsection
