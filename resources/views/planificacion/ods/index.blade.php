@extends('layouts.app-simple')
@section('title', 'ODS')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/ods.css') }}?v={{ filemtime(public_path('css/modules/ods.css')) }}">
@endpush

@section('content')

{{-- BARRA DE BÚSQUEDA CON SELECTOR DE CRITERIO --}}
<div class="ods-index__style-001">
    <form method="GET" action="{{ route('planificacion.ods.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="ods-index__entity-filter">
                <label for="entidad_id" class="ods-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="ods-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="ods-index__style-002">

            <div class="ods-index__style-003">
                <label class="ods-index__style-004">
                    Buscar por
                </label>
                <select name="criterio" id="criterio" onchange="actualizarCampo()"
                     class="ods-index__style-005">
                    <option value="nombre" {{ request('criterio', 'nombre') === 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="estado" {{ request('criterio') === 'estado' ? 'selected' : '' }}>Estado</option>
                </select>
            </div>

            <div id="campo-texto" class="ods-index__style-006">
                <label class="ods-index__style-004">
                    Valor a buscar
                </label>
                <input type="text" name="valor" value="{{ request('valor') }}"
                    placeholder="Escribe parte del nombre del ODS..."
                     class="ods-index__style-007">
            </div>

            <div id="campo-estado" class="ods-index__style-008">
                <label class="ods-index__style-004">
                    Selecciona el estado
                </label>
                <select name="estado"
                     class="ods-index__style-005">
                    <option value="">-- Todos --</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="ods-index__style-009">
                <button type="submit"
                     class="ods-index__style-010">
                    Buscar
                </button>
                <a href="{{ route('planificacion.ods.index') }}"
                     class="ods-index__style-011">
                    Limpiar
                </a>
            </div>

        </div>
    </form>
</div>

<div class="ods-index__style-012">
    <div>
        <h2 class="ods-index__style-013">Mis Objetivos de Desarrollo Sostenible</h2>
        <p class="ods-index__style-014">{{ $ods->total() }} ODS encontrado(s)</p>
    </div>
    @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.create') }}"
        class="ods-index__style-015">
        + Nuevo ODS
    </a>
@endif
</div>

<div class="ods-index__style-016">
    <table class="ods-index__style-017">
        <thead>
            <tr class="ods-index__style-018">
                <th class="ods-index__style-019">N°</th>
                <th class="ods-index__style-020">Nombre</th>
                @if(auth()->user()->esSuperAdmin())
                    <th class="ods-index__style-020">Entidad</th>
                @endif
                <th class="ods-index__style-020">Metas</th>
                <th class="ods-index__style-020">Descripción</th>
                <th class="ods-index__style-020">Estado</th>
                <th class="ods-index__style-020">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ods as $od)
                <tr class="ods-index__style-021">
                    <td class="ods-index__style-022">{{ $od->numero }}</td>
                    <td class="ods-index__style-023">{{ $od->nombre }}</td>
                    @if(auth()->user()->esSuperAdmin())
                        <td class="ods-index__style-024">
                            {{ $od->user?->entidad?->razon_social ?? 'Sin entidad asignada' }}
                        </td>
                    @endif
                    <td class="ods-index__style-024">
                        @if($od->metas_seleccionadas_count > 0)
                            {{ $od->metas_seleccionadas_count }} {{ Str::plural('meta', $od->metas_seleccionadas_count) }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="ods-index__style-024">{{ Str::limit($od->descripcion, 60) ?? '—' }}</td>
                    <td class="ods-index__style-025">
                        @if($od->estado)
                            <span class="ods-index__style-026">Activo</span>
                        @else
                            <span class="ods-index__style-027">Inactivo</span>
                        @endif
                    </td>
                    <td class="ods-index__style-025">
                        <div class="ods-index__style-028">
                            <a href="{{ route('planificacion.ods.show', $od) }}" class="ods-index__style-029">Ver</a>
                            @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.edit', $od) }}" class="ods-index__style-030">Editar</a>
@endif
                            @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.ods.destroy', $od) }}"
                                  onsubmit="return confirm('¿Eliminar este ODS?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ods-index__style-031">Eliminar</button>
                            </form>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->esSuperAdmin() ? 7 : 6 }}" class="ods-index__style-032">
                        No se encontraron ODS. @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.create') }}" class="ods-index__style-033">Agregar el primero</a>
@endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="ods-index__style-034">{{ $ods->links() }}</div>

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
