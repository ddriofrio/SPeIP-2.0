@extends('layouts.app-simple')
@section('title', 'Detalle Indicador')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.indicador.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $indicador->nombre_indicador }}</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;margin-bottom:1.25rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Meta</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $indicador->meta->nombre_meta }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">OEI</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $indicador->meta->oei->nombre }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Tipo (patrón)</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $indicador->tipo_indicador }}</p>
        </div>

        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Unidad de medida</p>
            <p style="font-size:0.875rem;font-weight:600;color:#1A3A5C;">{{ $indicador->unidad_medida }}</p>
        </div>

        @if($indicador->descripcion)
        <div style="grid-column:span 2;">
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Descripción</p>
            <p style="font-size:0.875rem;color:#374151;margin-top:0.25rem;">{{ $indicador->descripcion }}</p>
        </div>
        @endif

    </div>

    <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
        @if(auth()->user()->esOperativo())
            <a href="{{ route('planificacion.seguimiento.create', ['tipo_modulo' => 'indicador', 'proyecto_id' => $indicador->meta->proyecto_id, 'meta_id' => $indicador->meta_id, 'indicador_id' => $indicador->id]) }}"
               style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
                Registrar avance
            </a>
        @endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.indicador.edit', $indicador) }}"
           style="background:#C8922A;color:white;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border-radius:8px;text-decoration:none;">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.indicador.destroy', $indicador) }}"
              onsubmit="return confirm('¿Eliminar este indicador?');">
            @csrf @method('DELETE')
            <button type="submit"
                style="background:#FEF2F2;color:#DC2626;font-weight:700;font-size:0.85rem;padding:0.55rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <h3 style="font-size:0.95rem;font-weight:700;color:#1A3A5C;margin-bottom:0.75rem;">Meta que mide</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Línea base</p>
            <p style="font-size:1.1rem;font-weight:800;color:#C8922A;">{{ $indicador->meta->linea_base }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Valor actual</p>
            <p style="font-size:1.1rem;font-weight:800;color:#1A3A5C;">{{ $indicador->meta->valor_actual }}</p>
        </div>
        <div>
            <p style="font-size:0.7rem;color:#718096;text-transform:uppercase;letter-spacing:0.06em;">Valor esperado</p>
            <p style="font-size:1.1rem;font-weight:800;color:#166534;">{{ $indicador->meta->valor_esperado }}</p>
        </div>
    </div>
    <a href="{{ route('planificacion.meta.show', $indicador->meta) }}"
       style="display:inline-block;margin-top:1rem;font-size:0.8rem;color:#2563EB;text-decoration:none;">
        Ver detalle de la meta →
    </a>
</div>
@endsection
