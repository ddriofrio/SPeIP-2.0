@extends('layouts.app-simple')
@section('title', 'Editar entidad')

@section('content')
<div class="mb-4">
    <a href="{{ route('superadmin.entidades.index') }}" class="text-sm text-gray-500 hover:underline">← Volver</a>
    <h2 class="text-lg font-bold text-[#1A3A5C] mt-1">Editar entidad</h2>
    <p class="text-xs text-gray-400">RUC: {{ $entidad->ruc }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:600px;">
    <form method="POST" action="{{ route('superadmin.entidades.update', $entidad) }}">
        @csrf
        @method('PUT')

        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Razón social
                </label>
                <input type="text" name="razon_social" value="{{ old('razon_social', $entidad->razon_social) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('razon_social')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Tipo de entidad
                </label>
                <select name="tipo_entidad"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ $entidad->tipo_entidad === $tipo ? 'selected' : '' }}>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
                @error('tipo_entidad')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Correo institucional
                </label>
                <input type="email" name="correo_institucional" value="{{ old('correo_institucional', $entidad->correo_institucional) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('correo_institucional')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar cambios
            </button>
            <a href="{{ route('superadmin.entidades.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection