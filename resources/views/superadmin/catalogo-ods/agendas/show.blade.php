@extends('layouts.app-simple')

@section('title', 'Detalle de agenda ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-agenda-show">
    <header class="ods-agenda-show__header">
        <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-show__back">← Volver a agendas</a>
        <span class="ods-agenda-show__eyebrow">Detalle de agenda</span>
        <h1>{{ $agenda->nombre }}</h1>
        <p>Período {{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}</p>
    </header>

    <section class="ods-agenda-show__summary">
        <div>
            <span>Estado</span>
            <strong>{{ $agenda->estado ? 'Activa' : 'Inactiva' }}</strong>
        </div>
        <div>
            <span>Objetivos ODS</span>
            <strong>{{ number_format($agenda->objetivos->count()) }}</strong>
        </div>
        <div>
            <span>Descripción</span>
            <strong>{{ $agenda->descripcion ?: 'Sin descripción' }}</strong>
        </div>
    </section>

    <section class="ods-agenda-show__objectives" aria-labelledby="ods-agenda-show-list-title">
        <div class="ods-agenda-show__section-heading">
            <h2 id="ods-agenda-show-list-title">Objetivos de esta agenda</h2>
            <a href="{{ route('superadmin.catalogo-ods.agendas.edit', $agenda) }}" class="ods-agenda-show__button">Actualizar agenda</a>
            <a href="{{ route('superadmin.catalogo-ods.agendas.objetivos', $agenda) }}" class="ods-agenda-show__button">Administrar objetivos</a>
        </div>

        @forelse ($agenda->objetivos as $objetivo)
            <article class="ods-agenda-show__objective">
                <header>
                    <h3>ODS {{ $objetivo->numero }} · {{ $objetivo->nombre }}</h3>
                    <span class="ods-agenda-show__status {{ $objetivo->estado ? 'ods-agenda-show__status--active' : 'ods-agenda-show__status--inactive' }}">
                        {{ $objetivo->estado ? 'Activo' : 'Inactivo' }}
                    </span>
                </header>

                @if ($objetivo->descripcion)
                    <p>{{ $objetivo->descripcion }}</p>
                @endif

                <ul>
                    @forelse ($objetivo->metas as $meta)
                        <li><strong>{{ $meta->codigo }}</strong> {{ $meta->descripcion }}</li>
                    @empty
                        <li>Este objetivo aún no tiene metas registradas.</li>
                    @endforelse
                </ul>
            </article>
        @empty
            <p class="ods-agenda-show__empty">Esta agenda aún no tiene objetivos ODS.</p>
        @endforelse
    </section>
</main>
@endsection
