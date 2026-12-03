@extends('layouts.app-simple')
@section('title', 'Detalle ODS')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.ods.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">ODS {{ $od->numero }}: {{ $od->nombre }}</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Número</p>
            <p style="font-size:1.5rem;font-weight:800;color:#C8922A;">{{ $od->numero }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Estado</p>
            @if($od->estado)
                <span style="background:#F0FDF4;color:#166534;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
            @else
                <span style="background:#F1F5F9;color:#64748B;font-size:0.75rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
            @endif
        </div>

        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Nombre</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $od->nombre }}</p>
        </div>

        @if($od->descripcion)
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción de la entidad</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $od->descripcion }}</p>
        </div>
        @endif

    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.edit', $od) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.ods.destroy', $od) }}"
              onsubmit="return confirm('¿Eliminar este ODS?');">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

{{-- Metas oficiales seleccionadas --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;max-width:640px;margin-top:1rem;">
    <div style="padding:0.75rem 1rem;border-bottom:1px solid #E2E8F0;">
        <h3 style="font-size:0.85rem;font-weight:700;color:#1A3A5C;">Metas de la Agenda 2030 ({{ $od->metasSeleccionadas->count() }})</h3>
    </div>
    @forelse($od->metasSeleccionadas as $meta)
        <div style="padding:0.65rem 1rem;border-bottom:1px solid #F1F5F9;font-size:0.85rem;color:#374151;">
            <span style="font-weight:700;color:#C8922A;">Meta {{ $meta->codigo }}</span> — {{ $meta->descripcion }}
        </div>
    @empty
        <p style="padding:1.5rem;text-align:center;color:#718096;font-size:0.85rem;">Este ODS no tiene metas seleccionadas aún.</p>
    @endforelse
</div>
@endsection