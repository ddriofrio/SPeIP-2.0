@extends('layouts.app-simple')
@section('title', 'Nueva Meta')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.meta.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nueva Meta</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    @if($proyectos->isEmpty())
        <p style="font-size:0.85rem;color:#718096;">
            No tienes proyectos disponibles para asignar una meta.
            <a href="{{ route('planificacion.proyecto.create') }}" style="color:#1A3A5C;font-weight:600;">Crear proyecto</a>
        </p>
    @else
    <form method="POST" action="{{ route('planificacion.meta.store') }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Proyecto</label>
                <select name="proyecto_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione un proyecto --</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" {{ old('proyecto_id') == $proyecto->id ? 'selected' : '' }}>
                            {{ $proyecto->nombre }} ({{ $proyecto->oei->nombre }})
                        </option>
                    @endforeach
                </select>
                <p style="font-size:0.75rem;color:#718096;margin-top:0.3rem;">El OEI se asigna automáticamente según el proyecto elegido.</p>
                @error('proyecto_id')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre de la meta</label>
                <input type="text" name="nombre_meta" value="{{ old('nombre_meta') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombre_meta')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Línea base</label>
                    <input type="number" step="0.01" name="linea_base" value="{{ old('linea_base', 0) }}"
                        style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                    @error('linea_base')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Valor actual</label>
                    <input type="number" step="0.01" name="valor_actual" value="{{ old('valor_actual', 0) }}"
                        style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                    @error('valor_actual')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Valor esperado</label>
                    <input type="number" step="0.01" name="valor_esperado" value="{{ old('valor_esperado', 0) }}"
                        style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                    @error('valor_esperado')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar Meta
            </button>
            <a href="{{ route('planificacion.meta.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
    @endif
</div>
@endsection
