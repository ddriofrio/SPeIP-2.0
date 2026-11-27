@extends('layouts.app-simple')
@section('title', 'Usuarios')

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('admin.usuarios.index') }}">
        <div style="display:flex;gap:0.75rem;align-items:flex-end;flex-wrap:wrap;">

            <div style="min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre / Apellido</option>
                    <option value="cedula" {{ request('criterio') === 'cedula' ? 'selected' : '' }}>Cédula</option>
                    <option value="rol"    {{ request('criterio') === 'rol'    ? 'selected' : '' }}>Rol</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" style="flex:1;min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe aquí..."
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;box-sizing:border-box;">
            </div>

            <div id="campo-rol" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona el rol
                </label>
                <select name="rol_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todos --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" {{ request('rol_id') == $rol->id ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $rol->nombre_rol)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="campo-estado" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona el estado
                </label>
                <select name="estado"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todos --</option>
                    <option value="activo"       {{ request('estado') === 'activo'       ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo"     {{ request('estado') === 'inactivo'     ? 'selected' : '' }}>Inactivo</option>
                    <option value="inhabilitado" {{ request('estado') === 'inhabilitado' ? 'selected' : '' }}>Inhabilitado</option>
                </select>
            </div>

            <div style="display:flex;gap:0.5rem;padding-bottom:1px;">
                <button type="submit"
                    style="background:#1A3A5C;color:white;font-weight:700;font-size:0.8rem;padding:0.55rem 1.5rem;border:none;border-radius:8px;cursor:pointer;white-space:nowrap;">
                    Buscar
                </button>
                <a href="{{ route('admin.usuarios.index') }}"
                    style="background:#F1F5F9;color:#64748B;font-weight:600;font-size:0.8rem;padding:0.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Usuarios de {{ $entidad->razon_social }}</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">
            {{ $usuarios->total() }} usuario(s) encontrado(s)
        </p>
    </div>
    <a href="{{ route('admin.usuarios.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo usuario
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Cédula</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre completo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Correo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Rol</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usuarios as $usuario)
                <tr style="border-bottom:1px solid #F1F5F9;@if($usuario->trashed()) opacity:0.5; @endif">
                    <td style="padding:0.65rem 1rem;font-family:monospace;color:#64748B;font-size:0.8rem;">{{ $usuario->cedula }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">{{ $usuario->nombre_completo }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;">{{ $usuario->email }}</td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                            {{ ucwords(str_replace('_', ' ', $usuario->rol->nombre_rol)) }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @if($usuario->trashed())
                            <span style="background:#FEF2F2;color:#991B1B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inhabilitado</span>
                        @elseif($usuario->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @unless($usuario->trashed())
                            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                                <a href="{{ route('admin.usuarios.show', $usuario) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                                <a href="{{ route('admin.usuarios.inhabilitarForm', $usuario) }}" style="font-size:0.75rem;color:#DC2626;text-decoration:none;">Inhabilitar</a>
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:2rem;text-align:center;color:#718096;">
                        No se encontraron usuarios con los filtros aplicados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">{{ $usuarios->appends(request()->query())->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display  = 'none';
        document.getElementById('campo-rol').style.display    = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre' || criterio === 'cedula') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
            document.querySelector('#campo-texto input').placeholder =
                criterio === 'cedula' ? 'Escribe la cédula...' : 'Escribe nombre o apellido...';
        } else if (criterio === 'rol') {
            document.getElementById('campo-rol').style.display = 'flex';
            document.getElementById('campo-rol').style.flexDirection = 'column';
            document.getElementById('campo-rol').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
