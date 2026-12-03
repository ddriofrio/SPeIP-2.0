@extends('layouts.app-simple')
@section('title', 'Detalle Proyecto')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $proyecto->cup }}</h2>
    <p style="font-size:0.75rem;color:#718096;">{{ $proyecto->nombre }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:700px;margin-bottom:1rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">OEI vinculado</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $proyecto->oei->nombre ?? '—' }}</p>
            <p style="font-size:0.75rem;color:#718096;">
                OPND: Objetivo {{ $proyecto->oei->opnd->numero ?? '—' }} —
                Plan: {{ $proyecto->oei->opnd->plan->nombre ?? '—' }}
            </p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Tipo</p>
            <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                {{ \App\Models\Proyecto::tipos()[$proyecto->tipo_proyecto] ?? $proyecto->tipo_proyecto }}
            </span>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Monto total</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">${{ number_format($proyecto->monto_total, 2) }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Fecha inicio</p>
            <p style="font-size:0.875rem;color:#374151;">{{ $proyecto->fecha_inicio->format('d/m/Y') }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Fecha fin</p>
            <p style="font-size:0.875rem;color:#374151;">{{ $proyecto->fecha_fin->format('d/m/Y') }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Duración</p>
            <p style="font-size:0.875rem;color:#374151;">{{ $proyecto->duracion }} meses</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Estado</p>
            @if($proyecto->estado)
                <span style="background:#F0FDF4;color:#166534;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
            @else
                <span style="background:#F1F5F9;color:#64748B;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
            @endif
        </div>

        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $proyecto->descripcion }}</p>
        </div>

    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
            <a href="{{ route('planificacion.seguimiento.create', ['tipo_modulo' => 'proyecto', 'proyecto_id' => $proyecto->id]) }}"
               style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
                Registrar avance
            </a>
        @endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.edit', $proyecto) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.inhabilitarForm', $proyecto) }}"
           style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Inhabilitar
        </a>
@endif
    </div>
</div>

{{-- Metas del proyecto --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;max-width:700px;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">Metas ({{ $proyecto->metas->count() }})</h3>
    </div>
    @forelse($proyecto->metas as $meta)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
            <span>{{ $meta->nombre_meta }}</span>
            <a href="{{ route('planificacion.meta.show', $meta) }}"
               style="flex-shrink:0;font-size:0.78rem;font-weight:700;color:#1A3A5C;background:#EAF4F8;padding:0.3rem 0.75rem;border-radius:6px;text-decoration:none;">
                Ver
            </a>
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">No hay metas vinculadas aún.</p>
    @endforelse
</div>
@endsection
