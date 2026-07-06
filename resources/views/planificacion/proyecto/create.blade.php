@extends('layouts.app-simple')
@section('title', 'Nuevo Proyecto')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nuevo Proyecto</h2>
    <p style="font-size:0.75rem;color:#718096;">El CUP se generará automáticamente al guardar.</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:700px;">
    <form method="POST" action="{{ route('planificacion.proyecto.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

            {{-- OPND --}}
            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Objetivo del Plan Nacional (OPND)
                </label>
                <select name="opnd_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione un OPND --</option>
                    @foreach($opnds as $opnd)
                        <option value="{{ $opnd->id }}" {{ old('opnd_id') == $opnd->id ? 'selected' : '' }}>
                            Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
                            ({{ $opnd->plan->nombre ?? '' }})
                        </option>
                    @endforeach
                </select>
                @error('opnd_id')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Nombre --}}
            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre del proyecto</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombre')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Descripción --}}
            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
                @error('descripcion')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Tipo --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Tipo de proyecto</label>
                <select name="tipo_proyecto"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $codigo => $label)
                        <option value="{{ $codigo }}" {{ old('tipo_proyecto') === $codigo ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_proyecto')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Monto --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Monto total ($)</label>
                <input type="number" name="monto_total" value="{{ old('monto_total') }}" step="0.01" min="0"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('monto_total')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Fecha inicio --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Fecha de inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('fecha_inicio')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Fecha fin --}}
            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Fecha de fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('fecha_fin')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar proyecto
            </button>
            <a href="{{ route('planificacion.proyecto.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection