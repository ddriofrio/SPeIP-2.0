@extends('layouts.app-simple')
@section('title', 'Seguimientos')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/seguimiento.css') }}?v={{ filemtime(public_path('css/modules/seguimiento.css')) }}">
@endpush

@section('content')
<div class="seguimiento-index__style-001">
    <div>
        <h2 class="seguimiento-index__style-002">{{ auth()->user()->esOperativo() ? 'Estado de mis seguimientos' : 'Seguimientos de planificación' }}</h2>
        <p class="seguimiento-index__style-003">
            {{ auth()->user()->esOperativo() ? 'Consulta el avance y las observaciones de revisión de tus proyectos.' : 'Historial de avances y revisiones de la planificación.' }}
        </p>
    </div>
    @if(auth()->user()->esRevisorInstitucional())
        <a href="{{ route('planificacion.seguimiento.create') }}" class="seguimiento-index__style-004">
            <span aria-hidden="true">＋</span> Registrar seguimiento
        </a>
    @endif
</div>

<div class="seguimiento-index__style-005">
    <form method="GET" action="{{ route('planificacion.seguimiento.index') }}">
        @if(isset($entidades) && $entidades->isNotEmpty())
            <div class="seguimiento-index__entity-filter">
                <label for="entidad_id" class="seguimiento-index__entity-filter-label">
                    Filtrar por entidad
                </label>
                <select id="entidad_id" name="entidad_id" class="seguimiento-index__entity-filter-select" onchange="this.form.submit()">
                    <option value="">Todas las entidades</option>
                    @foreach($entidades as $entidad)
                        <option value="{{ $entidad->id }}" {{ request('entidad_id') == $entidad->id ? 'selected' : '' }}>
                            {{ $entidad->razon_social }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="seguimiento-index__style-006">
            <div class="seguimiento-index__style-007">
                <label for="valor" class="seguimiento-index__style-008">Buscar proyecto, meta o indicador</label>
                <input id="valor" name="valor" type="search" value="{{ request('valor') }}" placeholder="Escribe un nombre, CUP u observación"
                     class="seguimiento-index__style-009">
            </div>
            <div class="seguimiento-index__style-010">
                <label for="proyecto_id" class="seguimiento-index__style-008">Proyecto</label>
                <select id="proyecto_id" name="proyecto_id" class="seguimiento-index__style-011">
                    <option value="">Todos los proyectos</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" @selected(request('proyecto_id') == $proyecto->id)>{{ $proyecto->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="seguimiento-index__style-012">
                <label for="tipo_modulo" class="seguimiento-index__style-008">Módulo</label>
                <select id="tipo_modulo" name="tipo_modulo" class="seguimiento-index__style-011">
                    <option value="">Todos</option>
                    @foreach(\App\Enums\TipoModuloSeguimiento::cases() as $tipo)
                        <option value="{{ $tipo->value }}" @selected(request('tipo_modulo') === $tipo->value)>{{ ucfirst($tipo->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="seguimiento-index__style-013">
                <label for="estado_informe" class="seguimiento-index__style-008">Estado</label>
                <select id="estado_informe" name="estado_informe" class="seguimiento-index__style-011">
                    <option value="">Todos los estados</option>
                    @foreach(\App\Enums\EstadoSeguimiento::cases() as $estado)
                        <option value="{{ $estado->value }}" @selected(request('estado_informe') === $estado->value)>{{ $estado->etiqueta() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="seguimiento-index__style-014">
                <label for="fecha_desde" class="seguimiento-index__style-008">Desde</label>
                <input id="fecha_desde" name="fecha_desde" type="date" value="{{ request('fecha_desde') }}" class="seguimiento-index__style-015">
            </div>
            <div class="seguimiento-index__style-014">
                <label for="fecha_hasta" class="seguimiento-index__style-008">Hasta</label>
                <input id="fecha_hasta" name="fecha_hasta" type="date" value="{{ request('fecha_hasta') }}" class="seguimiento-index__style-015">
            </div>
            <div class="seguimiento-index__style-016">
                <button type="submit" class="seguimiento-index__style-017">Buscar</button>
                <a href="{{ route('planificacion.seguimiento.index') }}" class="seguimiento-index__style-018">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<div class="seguimiento-index__style-019">
    <div class="seguimiento-index__style-020">
        <table class="seguimiento-index__style-021">
            <thead>
                <tr class="seguimiento-index__style-022">
                    <th class="seguimiento-index__style-023">Fecha</th>
                    <th class="seguimiento-index__style-023">Proyecto</th>
                    @if(auth()->user()->esSuperAdmin())<th class="seguimiento-index__style-023">Entidad</th>@endif
                    <th class="seguimiento-index__style-023">Módulo</th>
                    <th class="seguimiento-index__style-024">Avance</th>
                    <th class="seguimiento-index__style-023">Estado</th>
                    <th class="seguimiento-index__style-023">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seguimientos as $seguimiento)
                    <tr class="seguimiento-index__style-025">
                        <td class="seguimiento-index__style-026">{{ $seguimiento->fecha_seguimiento->format('d/m/Y') }}</td>
                        <td class="seguimiento-index__style-027">{{ $seguimiento->proyecto->nombre }}</td>
                        @if(auth()->user()->esSuperAdmin())<td class="seguimiento-index__style-026">{{ $seguimiento->proyecto->user->entidad->razon_social ?? '—' }}</td>@endif
                        <td class="seguimiento-index__style-026">
                            {{ ucfirst($seguimiento->tipo_modulo->value) }}
                            @if($seguimiento->meta) · {{ $seguimiento->meta->nombre_meta }} @endif
                            @if($seguimiento->indicador) · {{ $seguimiento->indicador->nombre_indicador }} @endif
                        </td>
                        <td class="seguimiento-index__style-028">{{ number_format((float) $seguimiento->avance_fisico, 2) }}%</td>
                        <td class="seguimiento-index__style-029"><span class="seguimiento-index__status seguimiento-index__status--{{ str_replace('_', '-', $seguimiento->estado_informe->value) }}">{{ $seguimiento->estado_informe->etiqueta() }}</span></td>
                        <td class="seguimiento-index__style-030">
                            <a href="{{ route('planificacion.seguimiento.show', $seguimiento) }}" class="seguimiento-index__style-031">Ver</a>
                            @if(auth()->user()->esRevisorInstitucional())
                                <a href="{{ route('planificacion.seguimiento.edit', $seguimiento) }}" class="seguimiento-index__style-032">Editar</a>
                                <form method="POST" action="{{ route('planificacion.seguimiento.destroy', $seguimiento) }}"  onsubmit="return confirm('¿Eliminar este seguimiento?')" class="seguimiento-index__style-033">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="seguimiento-index__style-034">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->esSuperAdmin() ? 7 : 6 }}" class="seguimiento-index__style-035">No hay seguimientos que coincidan con los filtros seleccionados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="seguimiento-index__style-036">{{ $seguimientos->links() }}</div>
@endsection
