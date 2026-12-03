@extends('layouts.app-simple')
@section('title', 'Metas')

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('planificacion.meta.index') }}">
        @include('planificacion.partials.filtro_entidad')
        <div style="display:flex;gap:0.75rem;align-items:flex-end;flex-wrap:wrap;">

            <div style="min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre de la meta</option>
                    <option value="proyecto" {{ request('criterio') === 'proyecto' ? 'selected' : '' }}>Proyecto</option>
                    <option value="indicador" {{ request('criterio') === 'indicador' ? 'selected' : '' }}>Tiene indicador</option>
                </select>
            </div>

            <div id="campo-texto" style="flex:1;min-width:200px;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre de la meta..."
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;box-sizing:border-box;">
            </div>

            <div id="campo-proyecto" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona el proyecto
                </label>
                <select name="proyecto_id"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todos --</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" {{ request('proyecto_id') == $proyecto->id ? 'selected' : '' }}>{{ $proyecto->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div id="campo-indicador" style="flex:1;min-width:200px;display:none;">
                <label style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">
                    Selecciona
                </label>
                <select name="indicador"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem 0.75rem;font-size:0.85rem;outline:none;background:white;box-sizing:border-box;">
                    <option value="">-- Todas --</option>
                    <option value="con" {{ request('indicador') === 'con' ? 'selected' : '' }}>Con indicador</option>
                    <option value="sin" {{ request('indicador') === 'sin' ? 'selected' : '' }}>Sin indicador</option>
                </select>
            </div>

            <div style="display:flex;gap:0.5rem;padding-bottom:1px;">
                <button type="submit"
                    style="background:#1A3A5C;color:white;font-weight:700;font-size:0.8rem;padding:0.55rem 1.5rem;border:none;border-radius:8px;cursor:pointer;white-space:nowrap;">
                    Buscar
                </button>
                <a href="{{ route('planificacion.meta.index') }}"
                    style="background:#F1F5F9;color:#64748B;font-weight:600;font-size:0.8rem;padding:0.55rem 1rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Metas</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">{{ $metas->total() }} meta(s) encontrada(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nueva Meta
    </a>
@endif
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Proyecto</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Línea base</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Valor actual</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Valor esperado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Indicador</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metas as $meta)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-weight:600;color:#1A3A5C;">{{ $meta->nombre_meta }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $meta->proyecto->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $meta->oei->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;">{{ $meta->linea_base }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:700;color:#1A3A5C;">{{ $meta->valor_actual }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:700;color:#166534;">{{ $meta->valor_esperado }}</td>
                    <td style="padding:0.65rem 1rem;">
                        @if($meta->indicador)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Registrado</span>
                        @else
                            <span style="background:#FFF7ED;color:#C2410C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Sin indicador</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.meta.show', $meta) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.edit', $meta) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.meta.destroy', $meta) }}"
                                  onsubmit="return confirm('¿Eliminar esta meta?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:2rem;text-align:center;color:#718096;">
                        No se encontraron metas. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.create') }}" style="color:#1A3A5C;font-weight:600;">Agregar la primera</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:1rem;">{{ $metas->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display = 'none';
        document.getElementById('campo-proyecto').style.display = 'none';
        document.getElementById('campo-indicador').style.display = 'none';

        if (criterio === 'nombre') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
        } else if (criterio === 'proyecto') {
            document.getElementById('campo-proyecto').style.display = 'flex';
            document.getElementById('campo-proyecto').style.flexDirection = 'column';
            document.getElementById('campo-proyecto').style.flex = '1';
        } else if (criterio === 'indicador') {
            document.getElementById('campo-indicador').style.display = 'flex';
            document.getElementById('campo-indicador').style.flexDirection = 'column';
            document.getElementById('campo-indicador').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
