@extends('layouts.app-simple')
@section('title', 'Indicadores')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/indicador.css') }}?v={{ filemtime(public_path('css/modules/indicador.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="indicador-index__style-001">
    <form method="GET" action="{{ route('planificacion.indicador.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="indicador-index__entity-filter">
                <label for="entidad_id" class="indicador-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="indicador-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="indicador-index__style-002">

            <div class="indicador-index__style-003">
                <label class="indicador-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="indicador-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="tipo" {{ request('criterio') === 'tipo' ? 'selected' : '' }}>Tipo (patrón)</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="indicador-index__style-006">
                <label class="indicador-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre del indicador..."
                     class="indicador-index__style-007">
            </div>

            <div id="campo-tipo" class="indicador-index__style-008">
                <label class="indicador-index__style-004">
                    Selecciona el tipo
                </label>
                <select name="tipo_indicador"
                     class="indicador-index__style-005">
                    <option value="">-- Todos --</option>
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ request('tipo_indicador') === $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                    @endforeach
                </select>
            </div>

            <div id="campo-estado" class="indicador-index__style-008">
                <label class="indicador-index__style-004">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="indicador-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="indicador-index__style-009">
                <button type="submit"
                     class="indicador-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.indicador.index') }}"
                     class="indicador-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="indicador-index__style-012">
    <div>
        <h2 class="indicador-index__style-013">Indicadores</h2>
        <p class="indicador-index__style-014">{{ $indicadores->total() }} indicador(es) encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.indicador.create') }}"
        class="indicador-index__style-015">
        + Nuevo Indicador
    </a>
@endif
</div>

<div class="indicador-index__style-016">
    <table class="indicador-index__style-017">
        <thead>
            <tr class="indicador-index__style-018">
                <th class="indicador-index__style-019">Nombre</th>
                <th class="indicador-index__style-019">Meta</th>
                <th class="indicador-index__style-019">OEI</th>
                <th class="indicador-index__style-019">Tipo</th>
                <th class="indicador-index__style-019">Unidad</th>
                <th class="indicador-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($indicadores as $indicador)
                <tr class="indicador-index__style-020">
                    <td class="indicador-index__style-021">{{ $indicador->nombre_indicador }}</td>
                    <td class="indicador-index__style-022">{{ $indicador->meta->nombre_meta }}</td>
                    <td class="indicador-index__style-022">{{ $indicador->meta->oei->nombre }}</td>
                    <td class="indicador-index__style-022">{{ $indicador->tipo_indicador }}</td>
                    <td class="indicador-index__style-022">{{ $indicador->unidad_medida }}</td>
                    <td class="indicador-index__style-023">
                        <div class="indicador-index__style-024">
                            <a href="{{ route('planificacion.indicador.show', $indicador) }}" class="indicador-index__style-025">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.indicador.edit', $indicador) }}" class="indicador-index__style-026">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.indicador.destroy', $indicador) }}"
                                  onsubmit="return confirm('¿Eliminar este indicador?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="indicador-index__style-027">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="indicador-index__style-028">
                        No se encontraron indicadores. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.indicador.create') }}" class="indicador-index__style-029">Agregar el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="indicador-index__style-030">{{ $indicadores->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display = 'none';
        document.getElementById('campo-tipo').style.display = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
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
