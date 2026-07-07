@extends('layouts.app-simple')
@section('title', 'Proyectos')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;"> {{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Proyectos registrados por ti</p>
    </div>
    <a href="{{ route('planificacion.proyecto.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo proyecto
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">CUP</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Tipo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Monto</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyectos as $proyecto)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-family:monospace;font-size:0.8rem;color:#C8922A;font-weight:700;">
                        {{ $proyecto->cup }}
                    </td>
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">
                        {{ Str::limit($proyecto->nombre, 40) }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                            {{ $proyecto->tipo_proyecto }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">
                        {{ Str::limit($proyecto->oei->nombre ?? '—', 30) }}
                    </td>
                    <td style="padding:0.65rem 1rem;color:#374151;font-size:0.8rem;">
                        ${{ number_format($proyecto->monto_total, 2) }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @if($proyecto->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.proyecto.show', $proyecto) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            <a href="{{ route('planificacion.proyecto.edit', $proyecto) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                            <a href="{{ route('planificacion.proyecto.inhabilitarForm', $proyecto) }}" style="font-size:0.75rem;color:#DC2626;text-decoration:none;">Inhabilitar</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:2rem;text-align:center;color:#718096;">
                        No tienes proyectos registrados. <a href="{{ route('planificacion.proyecto.create') }}" style="color:#1A3A5C;font-weight:600;">Crear el primero</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection