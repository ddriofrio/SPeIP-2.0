@extends('layouts.app-simple')

@section('title', 'Objetivos de la agenda ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-objective-admin">
    <header class="ods-objective-admin__header">
        <a href="{{ route('superadmin.catalogo-ods.agendas.edit', $agenda) }}" class="ods-objective-admin__back">
            ← Volver a la agenda
        </a>
        <span class="ods-objective-admin__eyebrow">
            {{ $agenda->nombre }} · {{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}
        </span>
        <h1>Objetivos de la agenda</h1>
        <p>Agrega objetivos ODS o actualiza los datos de los que ya están registrados.</p>
    </header>

    @if ($errors->any())
        <div class="ods-objective-admin__notice ods-objective-admin__notice--error" role="alert">
            <p>Revisa los datos del objetivo:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="ods-objective-admin__panel" aria-labelledby="ods-objective-create-title">
        <div class="ods-objective-admin__section-heading">
            <div>
                <h2 id="ods-objective-create-title">Agregar objetivo ODS</h2>
                <p>Los objetivos registrados aparecerán en la lista para que puedas administrarlos.</p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('superadmin.catalogo-ods.objetivos.store', $agenda) }}"
            class="ods-objective-admin__form"
        >
            @csrf
            <input type="hidden" name="estado" value="1">

            <label>
                <span>Número ODS</span>
                <input type="number" name="numero" value="{{ old('numero') }}" min="1" max="17" required>
            </label>

            <label>
                <span>Nombre</span>
                <input type="text" name="nombre" value="{{ old('nombre') }}" maxlength="255" required>
            </label>

            <label class="ods-objective-admin__wide">
                <span>Descripción</span>
                <textarea name="descripcion" rows="3" maxlength="2000">{{ old('descripcion') }}</textarea>
            </label>

            <div class="ods-objective-admin__actions">
                <button type="submit" class="ods-objective-admin__button">Agregar objetivo</button>
            </div>
        </form>
    </section>

    <section class="ods-objective-admin__list" aria-labelledby="ods-objective-list-title">
        <div class="ods-objective-admin__section-heading">
            <div>
                <h2 id="ods-objective-list-title">Objetivos registrados</h2>
                <p>{{ number_format($agenda->objetivos->count()) }} objetivo(s) en esta agenda.</p>
            </div>
        </div>

        @forelse ($agenda->objetivos as $objetivo)
            <article class="ods-objective-admin__item">
                <header class="ods-objective-admin__item-header">
                    <div>
                        <span class="ods-objective-admin__number">ODS {{ $objetivo->numero }}</span>
                        <h3>{{ $objetivo->nombre }}</h3>
                    </div>
                    <span class="ods-agenda-index__status {{ $objetivo->estado ? 'ods-agenda-index__status--active' : 'ods-agenda-index__status--inactive' }}">
                        {{ $objetivo->estado ? 'Activo' : 'Inactivo' }}
                    </span>
                </header>

                <div class="ods-objective-admin__counts">
                    <span>{{ number_format($objetivo->metas_count) }} metas</span>
                    <span>{{ number_format($objetivo->registros_usados) }} registros institucionales relacionados</span>
                </div>

                <form
                    id="ods-objetivo-{{ $objetivo->id }}"
                    method="POST"
                    action="{{ route('superadmin.catalogo-ods.objetivos.update', [$agenda, $objetivo]) }}"
                    class="ods-objective-admin__form ods-objective-admin__form--existing"
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="estado" value="{{ (int) $objetivo->estado }}">

                    <label>
                        <span>Número ODS</span>
                        <input type="number" name="numero" value="{{ $objetivo->numero }}" min="1" max="17" required>
                    </label>

                    <label>
                        <span>Nombre</span>
                        <input type="text" name="nombre" value="{{ $objetivo->nombre }}" maxlength="255" required>
                    </label>

                    <label class="ods-objective-admin__wide">
                        <span>Descripción</span>
                        <textarea name="descripcion" rows="3" maxlength="2000">{{ $objetivo->descripcion }}</textarea>
                    </label>
                </form>

                <div class="ods-objective-admin__item-actions">
                    <button type="submit" form="ods-objetivo-{{ $objetivo->id }}" class="ods-objective-admin__button">
                        Guardar cambios
                    </button>
                    <a
                        href="{{ route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo]) }}"
                        class="ods-objective-admin__button ods-objective-admin__button--secondary"
                    >
                        Administrar metas
                    </a>
                    @if ($objetivo->estado)
                        <form
                            method="POST"
                            action="{{ route('superadmin.catalogo-ods.objetivos.inhabilitar', [$agenda, $objetivo]) }}"
                            onsubmit="return confirm('¿Inhabilitar este objetivo ODS? Los registros institucionales relacionados se conservarán.')"
                        >
                            @csrf
                            <button type="submit" class="ods-objective-admin__button ods-objective-admin__button--danger">
                                Inhabilitar
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="ods-objective-admin__empty">Todavía no hay objetivos en esta agenda. Usa el formulario para agregar el primero.</p>
        @endforelse
    </section>
</main>
@endsection
