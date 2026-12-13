@extends('layouts.app-simple')
@section('title', 'Proyectos')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/proyecto.css') }}?v={{ filemtime(public_path('css/modules/proyecto.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="proyecto-index__style-001">
    <form method="GET" action="{{ route('planificacion.proyecto.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="proyecto-index__entity-filter">
                <label for="entidad_id" class="proyecto-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="proyecto-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="proyecto-index__style-002">

            <div class="proyecto-index__style-003">
                <label class="proyecto-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="proyecto-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="cup" {{ request('criterio') === 'cup' ? 'selected' : '' }}>CUP</option>
                    <option value="tipo" {{ request('criterio') === 'tipo' ? 'selected' : '' }}>Tipo de proyecto</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="proyecto-index__style-006">
                <label class="proyecto-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe aquí..."
                     class="proyecto-index__style-007">
            </div>

            <div id="campo-tipo" class="proyecto-index__style-008">
                <label class="proyecto-index__style-004">
                    Selecciona el tipo
                </label>
                <select name="tipo_proyecto"
                     class="proyecto-index__style-005">
                    <option value="">-- Todos --</option>
                    @foreach($tipos as $valor => $etiqueta)
                        <option value="{{ $valor }}" {{ request('tipo_proyecto') === $valor ? 'selected' : '' }}>{{ $valor }} — {{ $etiqueta }}</option>
                    @endforeach
                </select>
            </div>

            <div id="campo-estado" class="proyecto-index__style-008">
                <label class="proyecto-index__style-004">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="proyecto-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="inhabilitado" {{ request('estado') === 'inhabilitado' ? 'selected' : '' }}>Inhabilitado</option>
                </select>
            </div>

            <div class="proyecto-index__style-009">
                <button type="submit"
                     class="proyecto-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.proyecto.index') }}"
                     class="proyecto-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="proyecto-index__style-012">
    <div>
        <h2 class="proyecto-index__style-013"> {{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p class="proyecto-index__style-014">{{ $proyectos->total() }} proyecto(s) encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.create') }}"
        class="proyecto-index__style-015">
        + Nuevo proyecto
    </a>
@endif
</div>

<div class="proyecto-index__style-016">
    <table class="proyecto-index__style-017">
        <thead>
            <tr class="proyecto-index__style-018">
                <th class="proyecto-index__style-019">CUP</th>
                <th class="proyecto-index__style-019">Nombre</th>
                <th class="proyecto-index__style-019">Tipo</th>
                <th class="proyecto-index__style-019">OEI</th>
                <th class="proyecto-index__style-019">Monto</th>
                <th class="proyecto-index__style-019">Estado</th>
                <th class="proyecto-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proyectos as $proyecto)
                <tr class="proyecto-index__row {{ $proyecto->trashed() ? 'proyecto-index__row--disabled' : '' }} proyecto-index__style-020" >
                    <td class="proyecto-index__style-021">
                        {{ $proyecto->cup }}
                    </td>
                    <td class="proyecto-index__style-022">
                        {{ Str::limit($proyecto->nombre, 40) }}
                    </td>
                    <td class="proyecto-index__style-023">
                        <span class="proyecto-index__style-024">
                            {{ $proyecto->tipo_proyecto }}
                        </span>
                    </td>
                    <td class="proyecto-index__style-025">
                        {{ Str::limit($proyecto->oei->nombre ?? '—', 30) }}
                    </td>
                    <td class="proyecto-index__style-026">
                        ${{ number_format($proyecto->monto_total, 2) }}
                    </td>
                    <td class="proyecto-index__style-023">
                        @if($proyecto->trashed())
                            <span class="proyecto-index__style-027">Inhabilitado</span>
                        @elseif($proyecto->estado)
                            <span class="proyecto-index__style-028">Activo</span>
                        @else
                            <span class="proyecto-index__style-029">Inactivo</span>
                        @endif
                    </td>
                    <td class="proyecto-index__style-023">
                        @unless($proyecto->trashed())
                            <div class="proyecto-index__style-030">
                                <a href="{{ route('planificacion.proyecto.show', $proyecto) }}" class="proyecto-index__style-031">Ver</a>
                                @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.edit', $proyecto) }}" class="proyecto-index__style-032">Editar</a>
@endif
                                @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.inhabilitarForm', $proyecto) }}" class="proyecto-index__style-033">Inhabilitar</a>
@endif
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="proyecto-index__style-034">
                        No se encontraron proyectos. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.create') }}" class="proyecto-index__style-035">Crear el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="proyecto-index__style-036">{{ $proyectos->links() }}</div>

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
