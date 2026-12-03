@extends('layouts.app-simple')
@section('title', 'Registrar seguimiento')

@section('content')
<div style="max-width:760px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('planificacion.seguimiento.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver a seguimientos</a>
        <h2 style="font-size:1.2rem;font-weight:700;color:#1A3A5C;margin-top:0.35rem;">Registrar avance</h2>
        <p style="font-size:0.85rem;color:#64748B;margin-top:0.25rem;">El porcentaje se guardará como un nuevo registro histórico, sin reemplazar avances anteriores.</p>
    </div>

    <div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;">
        <div style="padding:1rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;margin-bottom:1.25rem;">
            <p style="font-size:0.7rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.06em;">Elemento de planificación</p>
            <p style="font-size:0.95rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $proyecto->nombre }}</p>
            @if($meta)
                <p style="font-size:0.82rem;color:#475569;margin-top:0.2rem;">Meta: {{ $meta->nombre_meta }}</p>
            @endif
            @if($indicador)
                <p style="font-size:0.82rem;color:#475569;margin-top:0.2rem;">Indicador: {{ $indicador->nombre_indicador }}</p>
            @endif
            <span style="display:inline-block;margin-top:0.55rem;background:#EAF4F8;color:#1A3A5C;font-size:0.72rem;font-weight:700;padding:0.2rem 0.55rem;border-radius:100px;">
                Seguimiento de {{ $tipoModulo->value }}
            </span>
        </div>

        <form method="POST" action="{{ route('planificacion.seguimiento.store') }}">
            @csrf
            <input type="hidden" name="tipo_modulo" value="{{ $tipoModulo->value }}">
            <input type="hidden" name="proyecto_id" value="{{ $proyecto->id }}">
            @if($meta)
                <input type="hidden" name="meta_id" value="{{ $meta->id }}">
            @endif
            @if($indicador)
                <input type="hidden" name="indicador_id" value="{{ $indicador->id }}">
            @endif

            <div style="margin-bottom:1rem;">
                <label for="avance_fisico" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Avance físico (%)</label>
                <input id="avance_fisico" name="avance_fisico" type="number" min="0" max="100" step="0.01" required
                    value="{{ old('avance_fisico') }}"
                    style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                @error('avance_fisico') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                <p style="font-size:0.72rem;color:#64748B;margin-top:0.25rem;">Ingresa un valor entre 0 y 100.</p>
            </div>

            <div style="margin-bottom:1rem;">
                <label for="fecha_seguimiento" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Fecha del seguimiento</label>
                <input id="fecha_seguimiento" name="fecha_seguimiento" type="date" required max="{{ now()->toDateString() }}"
                    value="{{ old('fecha_seguimiento', now()->toDateString()) }}"
                    style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                @error('fecha_seguimiento') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:1.25rem;">
                <label for="observaciones" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Observaciones</label>
                <textarea id="observaciones" name="observaciones" rows="4" maxlength="5000"
                    style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;resize:vertical;">{{ old('observaciones') }}</textarea>
                @error('observaciones') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
            </div>

            <div style="display:flex;gap:0.75rem;align-items:center;">
                <button type="submit" style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.65rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">Guardar avance</button>
                <a href="{{ route('planificacion.seguimiento.index') }}" style="font-size:0.85rem;color:#64748B;text-decoration:none;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
