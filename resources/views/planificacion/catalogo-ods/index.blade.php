@extends('layouts.app-simple')

@section('title', 'Agendas y metas ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-catalog ods-catalog--consulta">
    <header class="ods-catalog__heading">
        <div>
            <span class="ods-catalog__eyebrow">Referencia institucional</span>
            <h1>Agendas y objetivos de desarrollo sostenible</h1>
            <p>Consulta las agendas oficiales, sus objetivos y las metas vinculadas.</p>
        </div>
    </header>

    <form method="GET" action="{{ route('planificacion.catalogo-ods.index') }}" class="ods-catalog__filters ods-catalog__filters--consulta">
        <label>
            <span>Buscar agenda</span>
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Nombre o versión">
        </label>

        <label>
            <span>Año incluido</span>
            <input type="number" name="anio" min="1900" max="2200" value="{{ $anio !== false ? $anio : '' }}" placeholder="Ej. 2030">
        </label>

        <div class="ods-catalog__filter-actions">
            <button type="submit" class="ods-catalog__button">Buscar</button>
            <a class="ods-catalog__link" href="{{ route('planificacion.catalogo-ods.index') }}">Limpiar</a>
        </div>
    </form>

    <section class="ods-catalog__reference-list" aria-label="Agendas oficiales">
        @forelse ($agendas as $agenda)
            <article class="ods-catalog__panel ods-catalog__reference-agenda">
                <header class="ods-catalog__reference-heading">
                    <div>
                        <h2>{{ $agenda->nombre }}</h2>
                        <p>{{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}</p>
                    </div>
                    @if ($agenda->descripcion)
                        <p>{{ $agenda->descripcion }}</p>
                    @endif
                </header>

                @forelse ($agenda->objetivos as $objetivo)
                    <section class="ods-catalog__reference-objective" aria-labelledby="ods-{{ $objetivo->id }}-title">
                        <h3 id="ods-{{ $objetivo->id }}-title">
                            ODS {{ $objetivo->numero }} · {{ $objetivo->nombre }}
                        </h3>

                        @if ($objetivo->descripcion)
                            <p class="ods-catalog__reference-description">{{ $objetivo->descripcion }}</p>
                        @endif

                        @if ($objetivo->metas->isNotEmpty())
                            <ul class="ods-catalog__reference-goals">
                                @foreach ($objetivo->metas as $meta)
                                    <li>
                                        <strong>{{ $meta->codigo }}</strong>
                                        <span>{{ $meta->descripcion }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="ods-catalog__hint">Este objetivo todavía no tiene metas activas registradas.</p>
                        @endif
                    </section>
                @empty
                    <p class="ods-catalog__empty">Esta agenda todavía no tiene objetivos activos.</p>
                @endforelse
            </article>
        @empty
            <p class="ods-catalog__empty">Todavía no hay agendas activas para consultar.</p>
        @endforelse
    </section>

    <div class="ods-catalog__pagination">{{ $agendas->links() }}</div>
</main>
@endsection
