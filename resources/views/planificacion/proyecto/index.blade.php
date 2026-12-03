@extends('layouts.app-simple')
@section('title', 'Proyectos')

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('planificacion.proyecto.index') }}">
        @include('planificacion.partials.filtro_entidad')
        <div style="display:flex;gap:0.75rem;align-items:flex-end;flex-wrap:wrap;">

            <div style="min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="cup" {{ request('criterio') === 'cup' ? 'selected' : '' }}>CUP</option>
                    <option value="tipo" {{ request('criterio') === 'tipo' ? 'selected' : '' }}>Tipo de proyecto</option>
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

            <div id="campo-tipo" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona el tipo
                </label>
                <select name="tipo_proyecto"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todos --</option>
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ request('tipo_proyecto') === $valor ? 'selected' : '' }}>{{ $valor }} — {{ $etiqueta }}</option>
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
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="inhabilitado" {{ request('estado') === 'inhabilitado' ? 'selected' : '' }}>Inhabilitado</option>
                </select>
            </div>

            <div style="display:flex;gap:0.5rem;padding-bottom:1px;">
                <button type="submit"
                    style="background:#1A3A5C;color:white;font-weight:700;font-size:0.8rem;padding:0.55rem 1.5rem;border:none;border-radius:8px;cursor:pointer;white-space:nowrap;">
                    Buscar
                </button>
                <a href="{{ route('planificacion.proyecto.index') }}"
                    style="background:#F1F5F9;color:#64748B;font-weight:600;font-size:0.8rem;padding:0.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;"> {{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">{{ $proyectos->total() }} proyecto(s) encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo proyecto
    </a>
@endif
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">CUP</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Tipo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Monto</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Estado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyectos as $proyecto)
                <tr style="border-bottom:1px solid #F1F5F9;@if($proyecto->trashed()) opacity:0.5; @endif">
                    <td style="padding:0.65rem 1rem;font-family:monospace;font-size:0.8rem;color:#C8922A;font-weight:700;">
                        {{ $proyecto->cup }}
                    </td>
                    <td style="padding:0.65rem 1rem;font-weight:500;color:#1A3A5C;">
                        {{ Str::limit($proyecto->nombre, 40) }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <span style="background:#EAF4F8;color:#1A3A5C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">
                            {{ $proyecto->tipo_proyecto }}
                        </span>
                    </td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">
                        {{ Str::limit($proyecto->oei->nombre ?? '—', 30) }}
                    </td>
                    <td style="padding:0.65rem 1rem;color:#374151;font-size:0.8rem;">
                        ${{ number_format($proyecto->monto_total, 2) }}
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @if($proyecto->trashed())
                            <span style="background:#FEF2F2;color:#991B1B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inhabilitado</span>
                        @elseif($proyecto->estado)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Activo</span>
                        @else
                            <span style="background:#F1F5F9;color:#64748B;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        @unless($proyecto->trashed())
                            <div style="display:flex;gap:0.75rem;">
                                <a href="{{ route('planificacion.proyecto.show', $proyecto) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                                @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.edit', $proyecto) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
@endif
                                @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.inhabilitarForm', $proyecto) }}" style="font-size:0.75rem;color:#DC2626;text-decoration:none;">Inhabilitar</a>
@endif
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:2rem;text-align:center;color:#718096;">
                        No se encontraron proyectos. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.create') }}" style="color:#1A3A5C;font-weight:600;">Crear el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">{{ $proyectos->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display = 'none';
        document.getElementById('campo-tipo').style.display = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre' || criterio === 'cup') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
            document.querySelector('#campo-texto input').placeholder =
                criterio === 'cup' ? 'Escribe el CUP...' : 'Escribe el nombre del proyecto...';
        } else if (criterio === 'tipo') {
            document.getElementById('campo-tipo').style.display = 'flex';
            document.getElementById('campo-tipo').style.flexDirection = 'column';
            document.getElementById('campo-tipo').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
