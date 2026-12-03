@extends('layouts.app-simple')
@section('title', 'Detalle del Plan')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $plan->nombre }}</h2>
    <p style="font-size:0.75rem;color:#718096;">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;margin-bottom:1rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción</p>
            <p style="font-size:0.875rem;color:#1A3A5C;margin-top:0.25rem;">{{ $plan->descripcion ?? '—' }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Misión</p>
            <p style="font-size:0.875rem;color:#1A3A5C;margin-top:0.25rem;">{{ $plan->mision ?? '—' }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Visión</p>
            <p style="font-size:0.875rem;color:#1A3A5C;margin-top:0.25rem;">{{ $plan->vision ?? '—' }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Estado</p>
            @if($plan->estado)
                <span style="background:#F0FDF4;color:#166534;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
            @else
                <span style="background:#F1F5F9;color:#64748B;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
            @endif
        </div>
    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.edit', $plan) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.inhabilitarForm', $plan) }}"
           style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Inhabilitar
        </a>
@endif
    </div>
</div>

{{-- OPND del plan --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">OPND vinculados ({{ $plan->opnds->count() }})</h3>
    </div>
    @forelse($plan->opnds as $opnd)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
            <span>Objetivo {{ $opnd->numero }}: {{ $opnd->nombre }}</span>
            <a href="{{ route('planificacion.opnd.show', $opnd) }}"
               style="flex-shrink:0;font-size:0.78rem;font-weight:700;color:#1A3A5C;background:#EAF4F8;padding:0.3rem 0.75rem;border-radius:6px;text-decoration:none;">
                Ver
            </a>
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">No hay OPND vinculados aún.</p>
    @endforelse
</div>

{{-- ODS a los que contribuye el plan --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;margin-top:1rem;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">ODS a los que contribuye ({{ $plan->ods->count() }})</h3>
    </div>
    @forelse($plan->ods as $od)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;">
            ODS {{ $od->numero }}: {{ $od->nombre }}
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">Este plan no tiene ODS seleccionados aún.</p>
    @endforelse
</div>

@endsection