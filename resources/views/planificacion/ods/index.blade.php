@extends('layouts.app-simple')
@section('title', 'ODS')

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('planificacion.ods.index') }}">
        @include('planificacion.partials.filtro_entidad')
        <div style="display:flex;gap:0.75rem;align-items:flex-end;flex-wrap:wrap;">

            <div style="min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" style="flex:1;min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre del ODS..."
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;box-sizing:border-box;">
            </div>

            <div id="campo-estado" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona el estado
                </label>
                <select name="estado"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div style="display:flex;gap:0.5rem;padding-bottom:1px;">
                <button type="submit"
                    style="background:#1A3A5C;color:white;font-weight:700;font-size:0.8rem;padding:0.55rem 1.5rem;border:none;border-radius:8px;cursor:pointer;white-space:nowrap;">
                    Buscar
                </button>
                <a href="{{ route('planificacion.ods.index') }}"
                    style="background:#F1F5F9;color:#64748B;font-weight:600;font-size:0.8rem;padding:0.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Mis Objetivos de Desarrollo Sostenible</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">{{ $ods->total() }} ODS encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo ODS
    </a>
@endif
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;width:60px;">N°</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Metas</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Descripción</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ods as $od)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-weight:800;color:#C8922A;font-size:1rem;">{{ $od->numero }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">{{ $od->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">
                        @if($od->metas_seleccionadas_count > 0)
                            {{ $od->metas_seleccionadas_count }} {{ Str::plural('meta', $od->metas_seleccionadas_count) }}
                        @else
                            —
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ Str::limit($od->descripcion, 60) ?? '—' }}</td>
                    <td style="padding:0.65rem 1rem;">
                        @if($od->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.ods.show', $od) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.edit', $od) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.ods.destroy', $od) }}"
                                  onsubmit="return confirm('¿Eliminar este ODS?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:2rem;text-align:center;color:#718096;">
                        No se encontraron ODS. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.create') }}" style="color:#1A3A5C;font-weight:600;">Agregar el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">{{ $ods->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
