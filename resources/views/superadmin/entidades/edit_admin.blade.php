@extends('layouts.app-simple')
@section('title', 'Editar administrador')

@section('content')
<div class="mb-4">
    <a href="{{ route('superadmin.entidades.show', $entidad) }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">Editar administrador</h2>
    <p style="font-size:0.75rem;color:#718096;">Entidad: {{ $entidad->razon_social }}</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:600px;">
    <form method="POST" action="{{ route('superadmin.entidades.updateAdmin', $entidad) }}">
        @csrf
        @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Cédula</label>
                <input type="text" name="cedula" value="{{ old('cedula', $admin->cedula) }}" maxlength="10"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('cedula')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Cargo</label>
                <input type="text" name="cargo" value="{{ old('cargo', $admin->cargo) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('cargo')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Nombres</label>
                <input type="text" name="nombres" value="{{ old('nombres', $admin->nombres) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('nombres')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Apellidos</label>
                <input type="text" name="apellidos" value="{{ old('apellidos', $admin->apellidos) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                @error('apellidos')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Correo institucional
                </label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                    placeholder="{{ 'usuario@' . $entidad->dominio }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
                <p style="font-size:0.7rem;color:#718096;margin-top:0.25rem;">{{ 'Solo se acepta @' . $entidad->dominio }}</p>
                @error('email')<p style="color:#ef4444;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $admin->telefono) }}"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.875rem;outline:none;box-sizing:border-box;">
            </div>

        </div>

        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#1A3A5C;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Guardar cambios
            </button>
            <a href="{{ route('superadmin.entidades.show', $entidad) }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection