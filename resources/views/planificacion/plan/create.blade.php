@extends('layouts.app-simple')
@section('title', 'Nuevo Plan Institucional')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Nuevo Plan Institucional</h2>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <form method="POST" action="{{ route('planificacion.plan.store') }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombre del plan</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombre')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Descripción</label>
                <textarea name="descripcion" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('descripcion') }}</textarea>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Misión</label>
                <textarea name="mision" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('mision') }}</textarea>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Visión</label>
                <textarea name="vision" rows="3"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">{{ old('vision') }}</textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Año inicio</label>
                    <input type="number" name="anio_inicio" value="{{ old('anio_inicio', date('Y')) }}" min="2000"
                        style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                    @error('anio_inicio')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Año fin</label>
                    <input type="number" name="anio_fin" value="{{ old('anio_fin', date('Y') + 4) }}" min="2000"
                        style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                    @error('anio_fin')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    ODS a los que contribuye este plan (opcional)
                </label>
                @if($misOds->isEmpty())
                    <p style="font-size:0.8rem;color:#94A3B8;margin:0;">
                        Todavía no has registrado ningún ODS.
                        <a href="{{ route('planificacion.ods.create') }}" style="color:#1A3A5C;font-weight:600;">Registrar uno</a>
                    </p>
                @else
                    <div style="display:flex;flex-direction:column;gap:0.5rem;max-height:220px;overflow-y:auto;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.75rem;">
                        @foreach($misOds as $od)
                            <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.82rem;color:#374151;cursor:pointer;">
                                <input type="checkbox" name="ods_seleccionados[]" value="{{ $od->id }}"
                                    style="margin-top:0.2rem;"
                                    {{ in_array($od->id, old('ods_seleccionados', [])) ? 'checked' : '' }}>
                                <span>ODS {{ $od->numero }}: {{ $od->nombre }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('ods_seleccionados')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar plan
            </button>
            <a href="{{ route('planificacion.plan.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection