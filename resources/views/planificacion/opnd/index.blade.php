@extends('layouts.app-simple')
@section('title', 'Objetivos del Plan Nacional')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">{{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Objetivos registrados por ti</p>
    </div>
    <a href="{{ route('planificacion.opnd.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo objetivo
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Plan</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Eje</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Objetivo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($opnds as $opnd)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $opnd->plan->nombre ?? '—' }}</td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                            {{ $opnd->eje }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;color:#374151;font-size:0.82rem;">{{ Str::limit($opnd->nombre, 80) }}</td>
                    <td style="padding:0.65rem 1rem;">
                        @if($opnd->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.opnd.show', $opnd) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            <a href="{{ route('planificacion.opnd.edit', $opnd) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                            <form method="POST" action="{{ route('planificacion.opnd.destroy', $opnd) }}"
                                  onsubmit="return confirm('¿Eliminar este objetivo?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:2rem;text-align:center;color:#718096;">
                        No tienes objetivos registrados. <a href="{{ route('planificacion.opnd.create') }}" style="color:#1A3A5C;font-weight:600;">Crear el primero</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection