@extends('layouts.app-simple')
@section('title', 'Detalle de usuario')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.usuarios.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $user->nombre_completo }}</h2>
    <p style="font-size:0.75rem;color:#718096;">{{ ucwords(str_replace('_', ' ', $user->rol->nombre_rol)) }} · {{ $user->entidad->razon_social ?? '—' }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Cédula</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;font-family:monospace;">{{ $user->cedula }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Cargo</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $user->cargo }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Nombres</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $user->nombres }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Apellidos</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $user->apellidos }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Correo</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $user->email }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Teléfono</p>
            <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;">{{ $user->telefono ?? '—' }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Rol</p>
            <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                {{ ucwords(str_replace('_', ' ', $user->rol->nombre_rol)) }}
            </span>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Estado</p>
            @if($user->estado)
                <span style="background:#F0FDF4;color:#166534;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
            @else
                <span style="background:#F1F5F9;color:#64748B;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
            @endif
        </div>

    </div>

    <div style="margin-top:1.5rem;padding-top:1rem;border-top:1px solid #E2E8F0;display:flex;gap:0.75rem;">
        <a href="{{ route('admin.usuarios.edit', $user) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
        <a href="{{ route('admin.usuarios.index') }}"
           style="font-size:0.85rem;color:#64748B;padding:0.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;">
            Volver al listado
        </a>
    </div>
</div>
@endsection
