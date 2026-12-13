@extends('layouts.app-simple')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/entidad.css') }}?v={{ filemtime(public_path('css/modules/entidad.css')) }}">
@endpush

@section('title', 'Entidades')

@section('content')
<div class="entidad-index__header">
    <h1 class="entidad-index__title">Entidades registradas</h1>
    <a href="{{ route('superadmin.entidades.create') }}" class="entidad-index__create-button">
        + Nueva entidad
    </a>
</div>

<section class="entidad-index__filter-card" aria-labelledby="entidad-filter-title">
    <h2 id="entidad-filter-title" class="entidad-index__filter-title">Filtrar entidades</h2>

    <form method="GET" action="{{ route('superadmin.entidades.index') }}" class="entidad-index__filters">
        <div class="entidad-index__filter-field entidad-index__filter-field--search">
            <label for="buscar" class="entidad-index__filter-label">Razón social o RUC</label>
            <input
                id="buscar"
                name="buscar"
                type="search"
                value="{{ request('buscar') }}"
                placeholder="Escribe una razón social o RUC"
                class="entidad-index__filter-control">
        </div>

        <div class="entidad-index__filter-field">
            <label for="tipo_entidad" class="entidad-index__filter-label">Tipo de entidad</label>
            <select id="tipo_entidad" name="tipo_entidad" class="entidad-index__filter-control">
                <option value="">Todos los tipos</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo }}" @selected(request('tipo_entidad') === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>

        <div class="entidad-index__filter-field">
            <label for="estado" class="entidad-index__filter-label">Estado</label>
            <select id="estado" name="estado" class="entidad-index__filter-control">
                <option value="">Todos los estados</option>
                <option value="activa" @selected(request('estado') === 'activa')>Activa</option>
                <option value="inactiva" @selected(request('estado') === 'inactiva')>Inactiva</option>
                <option value="inhabilitada" @selected(request('estado') === 'inhabilitada')>Inhabilitada</option>
            </select>
        </div>

        <div class="entidad-index__filter-actions">
            <button type="submit" class="entidad-index__filter-button">Buscar</button>
            <a href="{{ route('superadmin.entidades.index') }}" class="entidad-index__reset-button">Limpiar</a>
        </div>
    </form>
</section>

<div class="entidad-index__table-scroll">
    <table class="entidad-index__table">
        <thead>
            <tr>
                <th scope="col">RUC</th>
                <th scope="col">Razón social</th>
                <th scope="col">Tipo</th>
                <th scope="col">Administrador</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entidades as $entidad)
                @php $admin = $entidad->usuarios->first(); @endphp
                <tr class="entidad-index__row {{ $entidad->trashed() ? 'entidad-index__row--disabled' : '' }}">
                    <td class="entidad-index__cell entidad-index__ruc">{{ $entidad->ruc }}</td>
                    <td class="entidad-index__cell entidad-index__name">{{ $entidad->razon_social }}</td>
                    <td class="entidad-index__cell entidad-index__type">{{ $entidad->tipo_entidad }}</td>
                    <td class="entidad-index__cell">
                        @if($admin)
                            <span class="entidad-index__admin">{{ $admin->nombre_completo }}</span>
                        @else
                            <span class="entidad-index__no-admin">Sin administrador</span>
                        @endif
                    </td>
                    <td class="entidad-index__cell">
                        @if($entidad->trashed())
                            <span class="entidad-index__status entidad-index__status--disabled">Inhabilitada</span>
                        @elseif($entidad->estado)
                            <span class="entidad-index__status entidad-index__status--active">Activa</span>
                        @else
                            <span class="entidad-index__status entidad-index__status--inactive">Inactiva</span>
                        @endif
                    </td>
                    <td class="entidad-index__cell entidad-index__actions-cell">
                        @unless($entidad->trashed())
                            <div class="entidad-index__actions">
                                <a href="{{ route('superadmin.entidades.show', $entidad) }}"
                                   class="entidad-index__action entidad-index__action--view">Ver</a>
                                <a href="{{ route('superadmin.entidades.edit', $entidad) }}"
                                   class="entidad-index__action entidad-index__action--edit">Editar</a>
                                @if(!$admin)
                                    <a href="{{ route('superadmin.entidades.crearAdmin', $entidad) }}"
                                       class="entidad-index__action entidad-index__action--assign">Asignar admin</a>
                                @endif
                                <a href="{{ route('superadmin.entidades.inhabilitarForm', $entidad) }}"
                                   class="entidad-index__action entidad-index__action--disable">Inhabilitar</a>
                            </div>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="entidad-index__empty">
                        No hay entidades que coincidan con los filtros.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="entidad-index__pagination">{{ $entidades->links() }}</div>
@endsection
