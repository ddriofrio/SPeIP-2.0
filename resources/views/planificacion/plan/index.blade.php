@extends('layouts.app-simple')
@section('title', 'Planes Institucionales')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">
            {{ auth()->user()->entidades()->first()->razon_social ?? '' }}
        </h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Solo se muestran los planes que tú has creado</p>
    </div>
    <a href="{{ route('planificacion.plan.create') }}"
        style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo plan
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Período</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($planes as $plan)
            <tr style="border-bottom:1px solid #F1F5F9;">
                <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">{{ $plan->nombre }}</td>
                <td style="padding:0.65rem 1rem;color:#64748B;">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</td>
                <td style="padding:0.65rem 1rem;">
                    @if($plan->estado)
                    <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                    @else
                    <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                    @endif
                </td>
                <td style="padding:0.65rem 1rem;">
                    @if(!$plan->trashed())
                    <div style="display:flex;gap:0.75rem;">
                        <a href="{{ route('planificacion.plan.show', $plan) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                        <a href="{{ route('planificacion.plan.edit', $plan) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                        <a href="{{ route('planificacion.plan.inhabilitarForm', $plan) }}" style="font-size:0.75rem;color:#DC2626;text-decoration:none;">Inhabilitar</a>
                    </div>
                    @else
                    <span style="font-size:0.75rem;color:#CBD5E1;">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="padding:2rem;text-align:center;color:#718096;">
                    No tienes planes registrados. <a href="{{ route('planificacion.plan.create') }}" style="color:#1A3A5C;font-weight:600;">Crear el primero</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection