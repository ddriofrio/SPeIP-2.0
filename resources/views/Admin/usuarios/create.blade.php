@extends('layouts.app-simple')
@section('title', 'Nuevo usuario')

@section('content')
<div class="mt-6 mb-4">
    <a href="{{ route('admin.usuarios.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Registrar nuevo usuario</h2>
    <p style="font-size:0.75rem;color:#718096;">Entidad: <strong>{{ $entidad->razon_social }}</strong></p>
</div>

{{-- Aviso de dominio --}}
<div style="background:#EAF4F8;border:1px solid #B8D9E8;border-radius:10px;padding:0.75rem 1rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.6rem;">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#1A3A5C" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <p style="font-size:0.8rem;color:#1A3A5C;margin:0;">
        El correo del usuario debe usar el dominio institucional:
        <strong>{{ '@' . $entidad->dominio }}</strong>
    </p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:640px;">
    <form method="POST" action="{{ route('admin.usuarios.store') }}">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Cédula</label>
                <input type="text" name="cedula" value="{{ old('cedula') }}" maxlength="10"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('cedula')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Rol</label>
                <select name="rol_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Seleccione --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" {{ old('rol_id') == $rol->id ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $rol->nombre_rol)) }}
                        </option>
                    @endforeach
                </select>
                @error('rol_id')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombres')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('apellidos')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Correo institucional
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                    placeholder="usuario{{ '@' . $entidad->dominio }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                <p style="font-size:0.7rem;color:#718096;margin-top:0.25rem;">Solo se acepta {{ '@' . $entidad->dominio }}</p>
                @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

            <div style="grid-column:span 2;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Cargo</label>
                <input type="text" name="cargo" value="{{ old('cargo') }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('cargo')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

        </div>

        <p style="font-size:0.75rem;color:#718096;margin-top:1rem;">Se generará una contraseña temporal automáticamente.</p>

        <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Registrar usuario
            </button>
            <a href="{{ route('admin.usuarios.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
