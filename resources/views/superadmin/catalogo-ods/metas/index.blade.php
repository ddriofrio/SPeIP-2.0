@extends('layouts.app-simple')

@section('title', 'Metas de objetivo ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-meta-admin">
    <header class="ods-meta-admin__header">
        <a href="{{ route('superadmin.catalogo-ods.agendas.objetivos', $agenda) }}" class="ods-meta-admin__back">← Volver a objetivos</a>
        <span class="ods-meta-admin__eyebrow">{{ $agenda->nombre }} · {{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}</span>
        <h1>Metas oficiales del ODS {{ $objetivo->numero }}</h1>
        <p>{{ $objetivo->nombre }}</p>
    </header>

    @error('meta')
        <p class="ods-meta-admin__notice ods-meta-admin__notice--error">{{ $message }}</p>
    @enderror

    <section class="ods-meta-admin__panel" aria-labelledby="meta-create-title">
        <h2 id="meta-create-title">Registrar meta</h2>

        <form method="POST" action="{{ route('superadmin.catalogo-ods.metas.store', [$agenda, $objetivo]) }}" class="ods-meta-admin__form">
            @csrf
            <input type="hidden" name="estado" value="1">

            <label>
                <span>Código</span>
                <input name="codigo" value="{{ old('codigo') }}" required maxlength="10" placeholder="Ej. 4.1">
                @error('codigo')<small>{{ $message }}</small>@enderror
            </label>

            <label class="ods-meta-admin__wide">
                <span>Descripción</span>
                <textarea name="descripcion" rows="3" required maxlength="3000">{{ old('descripcion') }}</textarea>
                @error('descripcion')<small>{{ $message }}</small>@enderror
            </label>

            <div class="ods-meta-admin__actions">
                <button type="submit" class="ods-meta-admin__button">Guardar meta</button>
            </div>
        </form>
    </section>

    <section class="ods-meta-admin__list" aria-labelledby="meta-list-title">
        <div class="ods-meta-admin__section-heading">
            <div>
                <h2 id="meta-list-title">Metas registradas</h2>
                <p>{{ number_format($metas->total()) }} resultado(s)</p>
            </div>
        </div>

        <form method="GET" action="{{ route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]) }}" class="ods-meta-admin__filters">
            <label>
                <span>Buscar por código o descripción</span>
                <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Ej. 4.1">
            </label>

            <label>
                <span>Estado</span>
                <select name="estado">
                    <option value="">Todos</option>
                    <option value="1" @selected($estado === '1')>Activas</option>
                    <option value="0" @selected($estado === '0')>Inactivas</option>
                </select>
            </label>

            <div class="ods-meta-admin__actions">
                <button type="submit" class="ods-meta-admin__button">Buscar</button>
                <a href="{{ route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]) }}" class="ods-meta-admin__reset">Limpiar</a>
            </div>
        </form>

        <div class="ods-meta-admin__table-scroll">
            <table class="ods-meta-admin__table">
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Alineaciones</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Actualizar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($metas as $meta)
                        <tr>
                            <td class="ods-meta-admin__code">
                                <input type="text" name="codigo" value="{{ $meta->codigo }}" form="meta-{{ $meta->id }}" required maxlength="10">
                            </td>
                            <td>
                                <form id="meta-{{ $meta->id }}" method="POST" action="{{ route('superadmin.catalogo-ods.metas.update', [$agenda, $objetivo, $meta]) }}">
                                    @csrf
                                    @method('PUT')
                                    <textarea name="descripcion" rows="3" required maxlength="3000">{{ $meta->descripcion }}</textarea>
                                </form>
                            </td>
                            <td>{{ number_format($meta->selecciones_institucionales_count) }}</td>
                            <td>
                                <select name="estado" form="meta-{{ $meta->id }}" aria-label="Estado de meta {{ $meta->codigo }}">
                                    <option value="1" @selected($meta->estado)>Activa</option>
                                    <option value="0" @selected(! $meta->estado)>Inactiva</option>
                                </select>
                            </td>
                            <td>
                                <div class="ods-meta-admin__row-actions">
                                    <button type="submit" form="meta-{{ $meta->id }}" class="ods-meta-admin__row-button">Guardar</button>
                                    @if ($meta->estado)
                                        <form method="POST" action="{{ route('superadmin.catalogo-ods.metas.inhabilitar', [$agenda, $objetivo, $meta]) }}" onsubmit="return confirm('¿Inhabilitar esta meta? Los registros que ya la seleccionaron se conservarán.')">
                                            @csrf
                                            <button type="submit" class="ods-meta-admin__row-button ods-meta-admin__row-button--danger">Inhabilitar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ods-meta-admin__empty">No hay metas que coincidan con los filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="ods-meta-admin__pagination">{{ $metas->links() }}</div>
    </section>
</main>
@endsection
