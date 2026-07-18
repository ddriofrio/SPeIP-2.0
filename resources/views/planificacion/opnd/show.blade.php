@extends('layouts.app-simple')
@section('title', 'Detalle OPND')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.opnd.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">
        Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
    </h2>
    <p style="font-size:0.75rem;color:#718096;">Eje: {{ $opnd->eje }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;margin-bottom:1rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Plan</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $opnd->plan->nombre ?? '—' }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Eje</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $opnd->eje }}</p>
        </div>
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Objetivo</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">Objetivo {{ $opnd->numero }}: {{ $opnd->nombre }}</p>
        </div>
        @if($opnd->descripcion)
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción de la entidad</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $opnd->descripcion }}</p>
        </div>
        @endif
    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        <a href="{{ route('planificacion.opnd.edit', $opnd) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
        <form method="POST" action="{{ route('planificacion.opnd.destroy', $opnd) }}"
              onsubmit="return confirm('¿Eliminar este objetivo?');">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">
                Eliminar
            </button>
        </form>
    </div>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">OEI vinculados ({{ $opnd->oeis->count() }})</h3>
    </div>
    @forelse($opnd->oeis as $oei)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
            <span>{{ $oei->nombre }}</span>
            <a href="{{ route('planificacion.oei.show', $oei) }}"
               style="flex-shrink:0;font-size:0.78rem;font-weight:700;color:#1A3A5C;background:#EAF4F8;padding:0.3rem 0.75rem;border-radius:6px;text-decoration:none;">
                Ver
            </a>
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">No hay OEI vinculados aún.</p>
    @endforelse
</div>

{{-- ODS relacionados (matriz oficial PND ↔ Agenda 2030) --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;margin-top:1rem;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">ODS relacionados (oficial)</h3>
        <p style="font-size:0.72rem;color:#718096;margin-top:0.15rem;">Según la matriz de alineación PND 2024-2025 con la Agenda 2030.</p>
    </div>
    @forelse($opnd->odsDelCatalogo() as $ods)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
            <span>ODS {{ $ods['numero'] }}: {{ $ods['nombre'] }}</span>
            @if($odsRegistrados->has($ods['numero']))
                <a href="{{ route('planificacion.ods.show', $odsRegistrados[$ods['numero']]) }}"
                   style="flex-shrink:0;font-size:0.78rem;font-weight:700;color:#1A3A5C;background:#EAF4F8;padding:0.3rem 0.75rem;border-radius:6px;text-decoration:none;">
                    Ver
                </a>
            @else
                <span style="flex-shrink:0;font-size:0.72rem;color:#94A3B8;">Sin registrar</span>
            @endif
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">Este objetivo no tiene ODS relacionados en la matriz oficial.</p>
    @endforelse
</div>
@endsection