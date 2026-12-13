@extends('layouts.app-simple')
@section('title', 'Objetivos del Plan Nacional')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/opnd.css') }}?v={{ filemtime(public_path('css/modules/opnd.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="opnd-index__style-001">
    <form method="GET" action="{{ route('planificacion.opnd.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="opnd-index__entity-filter">
                <label for="entidad_id" class="opnd-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="opnd-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="opnd-index__style-002">

            <div class="opnd-index__style-003">
                <label class="opnd-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="opnd-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Objetivo (nombre)</option>
                    <option value="eje" {{ request('criterio') === 'eje' ? 'selected' : '' }}>Eje</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="opnd-index__style-006">
                <label class="opnd-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del objetivo..."
                     class="opnd-index__style-007">
            </div>

            <div id="campo-eje" class="opnd-index__style-008">
                <label class="opnd-index__style-004">
                    Selecciona el eje
                </label>
                <select name="eje"
                     class="opnd-index__style-005">
                    <option value="">-- Todos --</option>
                    @foreach($ejes as $eje)
                        <option value="{{ $eje }}" {{ request('eje') === $eje ? 'selected' : '' }}>{{ $eje }}</option>
                    @endforeach
                </select>
            </div>

            <div id="campo-estado" class="opnd-index__style-008">
                <label class="opnd-index__style-004">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="opnd-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="opnd-index__style-009">
                <button type="submit"
                     class="opnd-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.opnd.index') }}"
                     class="opnd-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="opnd-index__style-012">
    <div>
        <h2 class="opnd-index__style-013">{{ auth()->user()->entidades()->first()->razon_social ?? '' }}</h2>
        <p class="opnd-index__style-014">{{ $opnds->total() }} objetivo(s) encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.opnd.create') }}"
        class="opnd-index__style-015">
        + Nuevo objetivo
    </a>
@endif
</div>

<div class="opnd-index__style-016">
    <table class="opnd-index__style-017">
        <thead>
            <tr class="opnd-index__style-018">
                <th class="opnd-index__style-019">N°</th>
                <th class="opnd-index__style-019">Plan</th>
                <th class="opnd-index__style-019">Eje</th>
                <th class="opnd-index__style-019">Objetivo</th>
                <th class="opnd-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($opnds as $opnd)
                <tr class="opnd-index__style-020">
                    <td class="opnd-index__style-021">{{ $opnd->numero }}</td>
                    <td class="opnd-index__style-022">{{ $opnd->plan->nombre ?? '—' }}</td>
                    <td class="opnd-index__style-023">
                        <span class="opnd-index__style-024">
                            {{ $opnd->eje }}
                        </span>
                    </td>
                    <td class="opnd-index__style-025">{{ Str::limit($opnd->nombre, 70) }}</td>
                    <td class="opnd-index__style-023">
                        <div class="opnd-index__style-026">
                            <a href="{{ route('planificacion.opnd.show', $opnd) }}" class="opnd-index__style-027">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.opnd.edit', $opnd) }}" class="opnd-index__style-028">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.opnd.destroy', $opnd) }}"
                                  onsubmit="return confirm('¿Eliminar este objetivo?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="opnd-index__style-029">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="opnd-index__style-030">
                        No se encontraron objetivos. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.opnd.create') }}" class="opnd-index__style-031">Crear el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="opnd-index__style-032">{{ $opnds->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        document.getElementById('campo-texto').style.display = 'none';
        document.getElementById('campo-eje').style.display = 'none';
        document.getElementById('campo-estado').style.display = 'none';

        if (criterio === 'nombre') {
            document.getElementById('campo-texto').style.display = 'flex';
            document.getElementById('campo-texto').style.flexDirection = 'column';
            document.getElementById('campo-texto').style.flex = '1';
        } else if (criterio === 'eje') {
            document.getElementById('campo-eje').style.display = 'flex';
            document.getElementById('campo-eje').style.flexDirection = 'column';
            document.getElementById('campo-eje').style.flex = '1';
        } else if (criterio === 'estado') {
            document.getElementById('campo-estado').style.display = 'flex';
            document.getElementById('campo-estado').style.flexDirection = 'column';
            document.getElementById('campo-estado').style.flex = '1';
        }
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
