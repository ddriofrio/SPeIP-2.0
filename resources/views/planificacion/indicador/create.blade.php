@extends('layouts.app-simple')
@section('title', 'Nuevo Indicador')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.indicador.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nuevo Indicador</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    @if($metas->isEmpty())
        <p style="font-size:0.85rem;color:#718096;">
            No tienes metas disponibles para asignar un indicador (todas tus metas ya tienen uno, o aún no has creado ninguna).
            <a href="{{ route('planificacion.meta.create') }}" style="color:#1A3A5C;font-weight:600;">Crear meta</a>
        </p>
    @else
    <form method="POST" action="{{ route('planificacion.indicador.store') }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Meta</label>
                <select name="meta_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione una meta --</option>
                    @foreach($metas as $meta)
                        <option value="{{ $meta->id }}" {{ old('meta_id', $metaSeleccionada) == $meta->id ? 'selected' : '' }}>
                            {{ $meta->nombre_meta }} ({{ $meta->oei->nombre }})
                        </option>
                    @endforeach
                </select>
                @error('meta_id')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre del indicador</label>
                <input type="text" name="nombre_indicador" value="{{ old('nombre_indicador') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombre_indicador')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Tipo (patrón)</label>
                <select name="tipo_indicador"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione --</option>
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ old('tipo_indicador') == $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                    @endforeach
                </select>
                @error('tipo_indicador')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Unidad de medida</label>
                <input type="text" name="unidad_medida" value="{{ old('unidad_medida') }}" placeholder="Ej: Porcentaje, Número, Índice"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('unidad_medida')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar Indicador
            </button>
            <a href="{{ route('planificacion.indicador.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
    @endif
</div>
@endsection
