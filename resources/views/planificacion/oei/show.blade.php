@extends('layouts.app-simple')
@section('title', 'Detalle OEI')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.oei.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $oei->nombre }}</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;margin-bottom:1rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">OPND vinculado</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">
                Objetivo {{ $oei->opnd->numero ?? '—' }}: {{ $oei->opnd->nombre ?? '—' }}
            </p>
            <p style="font-size:0.75rem;color:#718096;">Plan: {{ $oei->opnd->plan->nombre ?? '—' }}</p>
        </div>

        @if($oei->descripcion)
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $oei->descripcion }}</p>
        </div>
        @endif

    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.oei.edit', $oei) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.oei.destroy', $oei) }}"
              onsubmit="return confirm('¿Eliminar este OEI?');">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

{{-- Proyectos del OEI --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">Proyectos ({{ $oei->proyectos->count() }})</h3>
    </div>
    @forelse($oei->proyectos as $proyecto)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
            <span>
                <span style="font-family:monospace;color:#C8922A;font-size:0.8rem;">{{ $proyecto->cup }}</span>
                — {{ $proyecto->nombre }}
            </span>
            <a href="{{ route('planificacion.proyecto.show', $proyecto) }}"
               style="flex-shrink:0;font-size:0.78rem;font-weight:700;color:#1A3A5C;background:#EAF4F8;padding:0.3rem 0.75rem;border-radius:6px;text-decoration:none;">
                Ver
            </a>
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">No hay proyectos vinculados aún.</p>
    @endforelse
</div>
@endsection