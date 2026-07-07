@extends('layouts.app-simple')
@section('title', 'OEI')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Mis Objetivos Estratégicos Institucionales</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">OEI registrados por ti</p>
    </div>
    <a href="{{ route('planificacion.oei.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo OEI
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OPND</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Plan</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Proyectos</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($oeis as $oei)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">
                        {{ Str::limit($oei->nombre, 50) }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                            Objetivo {{ $oei->opnd->numero ?? '—' }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">
                        {{ Str::limit($oei->opnd->plan->nombre ?? '—', 30) }}
                    </td>
                    <td style="padding:0.65rem 1rem;text-align:center;color:#64748B;">
                        {{ $oei->proyectos->count() }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.oei.show', $oei) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            <a href="{{ route('planificacion.oei.edit', $oei) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                            <form method="POST" action="{{ route('planificacion.oei.destroy', $oei) }}"
                                  onsubmit="return confirm('¿Eliminar este OEI?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:2rem;text-align:center;color:#718096;">
                        No tienes OEI registrados. <a href="{{ route('planificacion.oei.create') }}" style="color:#1A3A5C;font-weight:600;">Crear el primero</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection