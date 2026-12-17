@extends('layouts.app-simple')

@section('title', 'Agendas oficiales ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-agenda-index">
    <header class="ods-agenda-index__header">
        <div>
            <span class="ods-agenda-index__eyebrow">Administración nacional</span>
            <h1 class="ods-agenda-index__title">Agendas oficiales</h1>
            <p class="ods-agenda-index__description">
                Administra las agendas y los objetivos ODS. Solo una agenda puede estar activa; al activar otra, la vigente pasará a inactiva.
            </p>
        </div>

        <a href="{{ route('superadmin.catalogo-ods.agendas.create') }}" class="ods-agenda-index__create-button">
            + Registrar agenda
        </a>
    </header>

    <section class="ods-agenda-index__filter-card" aria-labelledby="ods-agenda-filter-title">
        <h2 id="ods-agenda-filter-title" class="ods-agenda-index__filter-title">Filtrar agendas</h2>

        <form method="GET" action="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-index__filters">
            <div class="ods-agenda-index__filter-field ods-agenda-index__filter-field--search">
                <label for="campo" class="ods-agenda-index__filter-label">¿Por qué quieres filtrar?</label>
                <select id="campo" name="campo" class="ods-agenda-index__filter-control">
                    <option value="">Selecciona un filtro</option>
                    <option value="nombre" @selected($campo === 'nombre')>Nombre de agenda</option>
                    <option value="periodo" @selected($campo === 'periodo')>Año</option>
                    <option value="estado" @selected($campo === 'estado')>Estado</option>
                </select>
            </div>

            <div class="ods-agenda-index__filter-field">
                <label for="valor-texto" class="ods-agenda-index__filter-label">¿Qué valor buscas?</label>
                <input
                    id="valor-texto"
                    name="valor"
                    type="search"
                    value="{{ $campo === 'estado' ? '' : $valor }}"
                    placeholder="Selecciona primero un filtro"
                    disabled
                    hidden
                    class="ods-agenda-index__filter-control">
            </div>

            <div class="ods-agenda-index__filter-field" id="valor-estado-contenedor" hidden>
                <label for="valor-estado" class="ods-agenda-index__filter-label">Estado de agenda</label>
                <select id="valor-estado" name="valor" class="ods-agenda-index__filter-control" disabled>
                    <option value="">Selecciona el estado</option>
                    <option value="activa" @selected($campo === 'estado' && $valor === 'activa')>Activa</option>
                    <option value="inactiva" @selected($campo === 'estado' && $valor === 'inactiva')>Inactiva</option>
                </select>
            </div>

            <div class="ods-agenda-index__filter-actions">
                <button type="submit" class="ods-agenda-index__filter-button">Buscar</button>
                <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-index__reset-button">Limpiar</a>
            </div>
        </form>
    </section>

    <section class="ods-agenda-index__table-section" aria-labelledby="ods-agenda-list-title">
        <div class="ods-agenda-index__table-heading">
            <h2 id="ods-agenda-list-title">Agendas registradas</h2>
            <span>{{ number_format($agendas->total()) }} resultado(s)</span>
        </div>

        <div class="ods-agenda-index__table-scroll">
            <table class="ods-agenda-index__table">
                <thead>
                    <tr>
                        <th scope="col">Agenda</th>
                        <th scope="col">Período</th>
                        <th scope="col">ODS activos</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agendas as $agenda)
                        <tr>
                            <td class="ods-agenda-index__name">{{ $agenda->nombre }}</td>
                            <td>{{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}</td>
                            <td>{{ number_format($agenda->objetivos_activos_count) }}</td>
                            <td>
                                <span class="ods-agenda-index__status {{ $agenda->estado ? 'ods-agenda-index__status--active' : 'ods-agenda-index__status--inactive' }}">
                                    {{ $agenda->estado ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <div class="ods-agenda-index__actions">
                                    <a href="{{ route('superadmin.catalogo-ods.agendas.show', $agenda) }}" class="ods-agenda-index__action ods-agenda-index__action--view">Ver</a>
                                    <a href="{{ route('superadmin.catalogo-ods.agendas.edit', $agenda) }}" class="ods-agenda-index__action ods-agenda-index__action--edit">Actualizar</a>
                                    @if ($agenda->estado)
                                        <a href="{{ route('superadmin.catalogo-ods.agendas.inhabilitarForm', $agenda) }}" class="ods-agenda-index__action ods-agenda-index__action--disable">Inhabilitar</a>
                                    @else
                                        <form method="POST" action="{{ route('superadmin.catalogo-ods.agendas.activar', $agenda) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="ods-agenda-index__action ods-agenda-index__action--activate"
                                                aria-label="Activar agenda {{ $agenda->nombre }}"
                                            >
                                                Activar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ods-agenda-index__empty">No hay agendas que coincidan con los filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="ods-agenda-index__pagination">{{ $agendas->links() }}</div>
    </section>
</main>

<script>
    const campoFiltro = document.getElementById('campo');
    const valorTexto = document.getElementById('valor-texto');
    const estadoContenedor = document.getElementById('valor-estado-contenedor');
    const valorEstado = document.getElementById('valor-estado');

    function actualizarCampoFiltro() {
        const filtraEstado = campoFiltro.value === 'estado';
        const hayFiltro = campoFiltro.value !== '';

        valorTexto.hidden = !hayFiltro || filtraEstado;
        valorTexto.disabled = !hayFiltro || filtraEstado;
        estadoContenedor.hidden = !filtraEstado;
        valorEstado.disabled = !filtraEstado;
        valorTexto.type = campoFiltro.value === 'periodo' ? 'number' : 'search';
        valorTexto.min = campoFiltro.value === 'periodo' ? '1900' : '';
        valorTexto.max = campoFiltro.value === 'periodo' ? '2200' : '';
        valorTexto.placeholder = campoFiltro.value === 'periodo'
            ? 'Ej. 2030'
            : 'Escribe el nombre de la agenda';
    }

    campoFiltro.addEventListener('change', actualizarCampoFiltro);
    actualizarCampoFiltro();
</script>
@endsection
