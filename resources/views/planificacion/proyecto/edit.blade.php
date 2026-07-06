@extends('layouts.app-simple')
@section('title', 'Editar Proyecto')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Editar Proyecto — {{ $proyecto->cup }}</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:700px;">
    <form method="POST" action="{{ route('planificacion.proyecto.update', $proyecto) }}">
        @csrf @method('PUT')
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">OPND</label>
                <select name="opnd_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    @foreach($opnds as $opnd)
                        <option value="{{ $opnd->id }}" {{ $proyecto->opnd_id == $opnd->id ? 'selected' : '' }}>
                            Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $proyecto->nombre) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Tipo de proyecto</label>
                <select name="tipo_proyecto"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    @foreach($tipos as $codigo => $label)
                        <option value="{{ $codigo }}" {{ $proyecto->tipo_proyecto === $codigo ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Monto total ($)</label>
                <input type="number" name="monto_total" value="{{ old('monto_total', $proyecto->monto_total) }}" step="0.01" min="0"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Fecha inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $proyecto->fecha_inicio->format('Y-m-d')) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Fecha fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $proyecto->fecha_fin->format('Y-m-d')) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.proyecto.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection