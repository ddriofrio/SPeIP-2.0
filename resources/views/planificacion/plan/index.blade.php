@extends('layouts.app-simple')
@section('title', 'Planes Institucionales')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/plan.css') }}?v={{ filemtime(public_path('css/modules/plan.css')) }}">
@endpush

@section('content')

{{-- FILTROS DE PLANES INSTITUCIONALES --}}
<section class="plan-index__style-001 plan-index__filters-card" aria-labelledby="plan-filters-title">
    <h2 id="plan-filters-title" class="plan-index__filters-title">Filtros para planes institucionales</h2>
    <form method="GET" action="{{ route('planificacion.plan.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="plan-index__entity-filter">
                <label for="entidad_id" class="plan-index__entity-filter-label">
                    Entidad responsable del plan
                </label>
                <select id="entidad_id" name="entidad_id" class="plan-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="plan-index__style-002 plan-index__filter-controls">

            <div class="plan-index__style-003 plan-index__filter-field">
                <label for="criterio" class="plan-index__style-004">
                    Criterio de búsqueda del plan
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="plan-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="plan-index__style-006 plan-index__filter-field">
                <label for="valor" class="plan-index__style-004">
                    Nombre del plan
                </label>
                <input id="valor" type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe el nombre del plan..."
                     class="plan-index__style-007">
            </div>

            <div id="campo-estado" class="plan-index__filter-field plan-index__filter-field--status" hidden>
                <label for="estado" class="plan-index__style-004">
                    Estado del plan
                </label>
                <select id="estado" name="estado" class="plan-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    <option value="inhabilitado" {{ request('estado') === 'inhabilitado' ? 'selected' : '' }}>Inhabilitado</option>
                </select>
            </div>

            <div class="plan-index__style-009 plan-index__filter-actions">
                <button type="submit"
                     class="plan-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.plan.index') }}"
                     class="plan-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</section>

<div class="plan-index__style-012">
    <div>
        <h2 class="plan-index__style-013">
            @if(auth()->user()->esSuperAdmin())
                {{ $entidades->firstWhere('id', request('entidad_id'))?->razon_social ?? 'Todas las entidades' }}
            @else
                {{ auth()->user()->entidades()->first()->razon_social ?? 'Mi entidad' }}
            @endif
        </h2>
        <p class="plan-index__style-014">{{ $planes->total() }} plan(es) encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.create') }}"
         class="plan-index__style-015">
        + Nuevo plan
    </a>
@endif
</div>

<div class="plan-index__style-016">
    <table class="plan-index__style-017">
        <thead>
            <tr class="plan-index__style-018">
                <th class="plan-index__style-019">Nombre</th>
                <th class="plan-index__style-019">Período</th>
                <th class="plan-index__style-019">Estado</th>
                <th class="plan-index__style-019">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($planes as $plan)
            <tr class="plan-index__style-020">
                <td class="plan-index__style-021">{{ $plan->nombre }}</td>
                <td class="plan-index__style-022">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</td>
                <td class="plan-index__style-023">
                    @if($plan->estado)
                    <span class="plan-index__style-024">Activo</span>
                    @else
                    <span class="plan-index__style-025">Inactivo</span>
                    @endif
                </td>
                <td class="plan-index__style-023">
                    @if(!$plan->trashed())
                    <div class="plan-index__style-026">
                        <a href="{{ route('planificacion.plan.show', $plan) }}" class="plan-index__style-027">Ver</a>
                        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.edit', $plan) }}" class="plan-index__style-028">Editar</a>
@endif
                        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.inhabilitarForm', $plan) }}" class="plan-index__style-029">Inhabilitar</a>
@endif
                    </div>
                    @else
                    <span class="plan-index__style-030">—</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="plan-index__style-031">
                    No se encontraron planes. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.create') }}" class="plan-index__style-032">Crear el primero</a>
@endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="plan-index__style-033">{{ $planes->links() }}</div>

<script>
    function actualizarCampo() {
        const criterio = document.getElementById('criterio').value;
        const campoTexto = document.getElementById('campo-texto');
        const campoEstado = document.getElementById('campo-estado');

        campoTexto.hidden = criterio !== 'nombre';
        campoEstado.hidden = criterio !== 'estado';
    }
    document.addEventListener('DOMContentLoaded', actualizarCampo);
</script>
@endsection
