@extends('layouts.app-simple')
@section('title', 'Usuarios del sistema')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Usuarios registrados</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Todos los usuarios del sistema excepto el SuperAdmin</p>
    </div>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre completo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Cédula</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Correo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Rol</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Entidad</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
                <tr style="border-bottom:1px solid #F1F5F9; @if($usuario->trashed()) opacity:0.5; @endif">
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">
                        {{ $usuario->nombre_completo }}
                    </td>
                    <td style="padding:0.65rem 1rem;font-family:monospace;color:#64748B;font-size:0.8rem;">
                        {{ $usuario->cedula }}
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;">
                        {{ $usuario->email }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;text-transform:uppercase;">
                            {{ str_replace('_', ' ', $usuario->rol->nombre_rol) }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">
                        {{ $usuario->entidad->razon_social ?? '—' }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @if($usuario->trashed())
                            <span style="background:#FEF2F2;color:#991B1B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                                Inhabilitado
                            </span>
                        @elseif($usuario->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                                Activo
                            </span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                                Inactivo
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:2rem;text-align:center;color:#718096;">
                        No hay usuarios registrados en el sistema.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">{{ $usuarios->links() }}</div>
@endsection