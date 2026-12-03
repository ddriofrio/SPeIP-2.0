@extends('layouts.app-simple')
@section('title', 'Detalle Meta')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.meta.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $meta->nombre_meta }}</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;margin-bottom:1.25rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Proyecto</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $meta->proyecto->nombre }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">OEI</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $meta->oei->nombre }}</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-top:1.25rem;">
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Línea base</p>
            <p style="font-size:1.3rem;font-weight:800;color:#64748B;">{{ $meta->linea_base }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Valor actual</p>
            <p style="font-size:1.3rem;font-weight:800;color:#1A3A5C;">{{ $meta->valor_actual }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Valor esperado</p>
            <p style="font-size:1.3rem;font-weight:800;color:#166534;">{{ $meta->valor_esperado }}</p>
        </div>
    </div>

    @if($meta->descripcion)
    <div style="margin-top:1.25rem;">
        <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción</p>
        <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $meta->descripcion }}</p>
    </div>
    @endif

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
            <a href="{{ route('planificacion.seguimiento.create', ['tipo_modulo' => 'meta', 'proyecto_id' => $meta->proyecto_id, 'meta_id' => $meta->id]) }}"
               style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
                Registrar avance
            </a>
        @endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.edit', $meta) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.meta.destroy', $meta) }}"
              onsubmit="return confirm('¿Eliminar esta meta?');">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;margin-bottom:1.25rem;">
    <h3 style="font-size:0.95rem;font-weight:700;color:#1A3A5C;margin-bottom:0.75rem;">Actualizar valor actual (seguimiento)</h3>
    @if(auth()->user()->esOperativo())
        <form method="POST" action="{{ route('planificacion.meta.actualizarValor', $meta) }}" style="display:flex;gap:0.75rem;align-items:flex-end;">
            @csrf
            <div style="flex:1;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nuevo valor actual</label>
                <input type="number" step="0.01" name="valor_actual" value="{{ $meta->valor_actual }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.6rem 1.25rem;border:none;border-radius:10px;cursor:pointer;">
                Actualizar
            </button>
        </form>
    @endif
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <h3 style="font-size:0.95rem;font-weight:700;color:#1A3A5C;margin-bottom:0.75rem;">Indicador que la mide</h3>

    @if($meta->indicador)
        <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $meta->indicador->nombre_indicador }}</p>
        <p style="font-size:0.8rem;color:#64748B;">{{ $meta->indicador->tipo_indicador }} · {{ $meta->indicador->unidad_medida }}</p>
        <a href="{{ route('planificacion.indicador.show', $meta->indicador) }}"
           style="display:inline-block;margin-top:0.75rem;font-size:0.8rem;color:#2563EB;text-decoration:none;">
            Ver detalle del indicador →
        </a>
    @else
        <p style="font-size:0.85rem;color:#718096;">
            Esta meta todavía no tiene un indicador asociado.
            @if(auth()->user()->esOperativo())
                <a href="{{ route('planificacion.indicador.create', ['meta_id' => $meta->id]) }}" style="color:#1A3A5C;font-weight:600;">Registrar indicador</a>
            @endif
        </p>
    @endif
</div>
@endsection
