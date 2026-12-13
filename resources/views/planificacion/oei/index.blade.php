@extends('layouts.app-simple')
@section('title', 'Objetivos Estratégicos Institucionales')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/oei.css') }}?v={{ filemtime(public_path('css/modules/oei.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="oei-index__style-001">
    <form method="GET" action="{{ route('planificacion.oei.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="oei-index__entity-filter">
                <label for="entidad_id" class="oei-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="oei-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="oei-index__style-002">

            <div class="oei-index__style-003">
                <label class="oei-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="oei-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre OEI</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="oei-index__style-006">
                <label class="oei-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre del OEI..."
                     class="oei-index__style-007">
            </div>

            <div id="campo-estado" class="oei-index__style-008">
                <label class="oei-index__style-004">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="oei-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="oei-index__style-009">
                <button type="submit"
                     class="oei-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.oei.index') }}"
                     class="oei-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="oei-index__style-012">
    <div>
        <h2 class="oei-index__style-013"> {{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p class="oei-index__style-014">{{ $oeis->total() }} OEI encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.oei.create') }}"
         class="oei-index__style-015">
        + Nuevo OEI
    </a>
@endif
</div>

<div class="oei-index__style-016">
    <table class="oei-index__style-017">
        <thead>
            <tr class="oei-index__style-018">
                <th class="oei-index__style-019">Nombre OEI</th>
                <th class="oei-index__style-019">OPND</th>
                <th class="oei-index__style-019">Plan</th>
                <th class="oei-index__style-019">Proyectos</th>
                <th class="oei-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($oeis as $oei)
            <tr class="oei-index__style-020">
                <td class="oei-index__style-021">
                    {{ Str::limit($oei->nombre, 50) }}
                </td>
                <td class="oei-index__style-022">
                    <span class="oei-index__style-023">
                        Objetivo {{ $oei->opnd->numero ?? '—' }}
                    </span>
                </td>
                <td class="oei-index__style-024">
                    {{ Str::limit($oei->opnd->plan->nombre ?? '—', 30) }}
                </td>
                <td class="oei-index__style-025">
                    {{ $oei->proyectos->count() }}
                </td>
                <td class="oei-index__style-022">
                    <div class="oei-index__style-026">
                        <a href="{{ route('planificacion.oei.show', $oei) }}" class="oei-index__style-027">Ver</a>
                        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.oei.edit', $oei) }}" class="oei-index__style-028">Editar</a>
@endif
                        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.oei.destroy', $oei) }}"
                            onsubmit="return confirm('¿Eliminar este OEI?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="oei-index__style-029">Eliminar</button>
                        </form>
@endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="oei-index__style-030">
                    No se encontraron OEI. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.oei.create') }}" class="oei-index__style-031">Crear el primero</a>
@endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="oei-index__style-032">{{ $oeis->links() }}</div>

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
