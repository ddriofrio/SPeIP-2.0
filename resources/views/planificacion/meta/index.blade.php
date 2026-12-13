@extends('layouts.app-simple')
@section('title', 'Metas')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/meta.css') }}?v={{ filemtime(public_path('css/modules/meta.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="meta-index__style-001">
    <form method="GET" action="{{ route('planificacion.meta.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="meta-index__entity-filter">
                <label for="entidad_id" class="meta-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="meta-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="meta-index__style-002">

            <div class="meta-index__style-003">
                <label class="meta-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="meta-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre de la meta</option>
                    <option value="proyecto" {{ request('criterio') === 'proyecto' ? 'selected' : '' }}>Proyecto</option>
                    <option value="indicador" {{ request('criterio') === 'indicador' ? 'selected' : '' }}>Tiene indicador</option>
                </select>
            </div>

            <div id="campo-texto" class="meta-index__style-006">
                <label class="meta-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre de la meta..."
                     class="meta-index__style-007">
            </div>

            <div id="campo-proyecto" class="meta-index__style-008">
                <label class="meta-index__style-004">
                    Selecciona el proyecto
                </label>
                <select name="proyecto_id"
                     class="meta-index__style-005">
                    <option value="">-- Todos --</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" {{ request('proyecto_id') == $proyecto->id ? 'selected' : '' }}>{{ $proyecto->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div id="campo-indicador" class="meta-index__style-008">
                <label class="meta-index__style-004">
                    Selecciona
                </label>
                <select name="indicador"
                     class="meta-index__style-005">
                    <option value="">-- Todas --</option>
                    <option value="con" {{ request('indicador') === 'con' ? 'selected' : '' }}>Con indicador</option>
                    <option value="sin" {{ request('indicador') === 'sin' ? 'selected' : '' }}>Sin indicador</option>
                </select>
            </div>

            <div class="meta-index__style-009">
                <button type="submit"
                     class="meta-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.meta.index') }}"
                     class="meta-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="meta-index__style-012">
    <div>
        <h2 class="meta-index__style-013">Metas</h2>
        <p class="meta-index__style-014">{{ $metas->total() }} meta(s) encontrada(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.create') }}"
        class="meta-index__style-015">
        + Nueva Meta
    </a>
@endif
</div>

<div class="meta-index__style-016">
    <table class="meta-index__style-017">
        <thead>
            <tr class="meta-index__style-018">
                <th class="meta-index__style-019">Nombre</th>
                <th class="meta-index__style-019">Proyecto</th>
                <th class="meta-index__style-019">OEI</th>
                <th class="meta-index__style-019">Línea base</th>
                <th class="meta-index__style-019">Valor actual</th>
                <th class="meta-index__style-019">Valor esperado</th>
                <th class="meta-index__style-019">Indicador</th>
                <th class="meta-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metas as $meta)
                <tr class="meta-index__style-020">
                    <td class="meta-index__style-021">{{ $meta->nombre_meta }}</td>
                    <td class="meta-index__style-022">{{ $meta->proyecto->nombre }}</td>
                    <td class="meta-index__style-022">{{ $meta->oei->nombre }}</td>
                    <td class="meta-index__style-023">{{ $meta->linea_base }}</td>
                    <td class="meta-index__style-024">{{ $meta->valor_actual }}</td>
                    <td class="meta-index__style-025">{{ $meta->valor_esperado }}</td>
                    <td class="meta-index__style-026">
                        @if($meta->indicador)
                            <span class="meta-index__style-027">Registrado</span>
                        @else
                            <span class="meta-index__style-028">Sin indicador</span>
                        @endif
                    </td>
                    <td class="meta-index__style-026">
                        <div class="meta-index__style-029">
                            <a href="{{ route('planificacion.meta.show', $meta) }}" class="meta-index__style-030">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.edit', $meta) }}" class="meta-index__style-031">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.meta.destroy', $meta) }}"
                                  onsubmit="return confirm('¿Eliminar esta meta?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="meta-index__style-032">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="meta-index__style-033">
                        No se encontraron metas. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.create') }}" class="meta-index__style-034">Agregar la primera</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="meta-index__style-035">{{ $metas->links() }}</div>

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
