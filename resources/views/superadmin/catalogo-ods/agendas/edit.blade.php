@extends('layouts.app-simple')

@section('title', 'Actualizar agenda ODS')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}"
    >
@endpush

@section('content')
<main class="ods-agenda-edit">
    {{-- Encabezado y navegación --}}
    <header class="ods-agenda-edit__header">
        <a
            href="{{ route('superadmin.catalogo-ods.agendas.index') }}"
            class="ods-agenda-edit__back"
        >
            ← Volver a agendas
        </a>

        <span class="ods-agenda-edit__eyebrow">Actualizar catálogo</span>
        <h1>{{ $agenda->nombre }}</h1>
        <p>Actualiza los datos generales de la agenda o administra sus objetivos ODS.</p>
    </header>

    {{-- Estado informativo; la inhabilitación se realiza desde Acciones en el listado --}}
    <section class="ods-agenda-edit__panel" aria-labelledby="agenda-update-title">
        <div class="ods-agenda-edit__section-heading">
            <div>
                <h2 id="agenda-update-title">Datos de la agenda</h2>
                <p>
                    Estado actual:
                    <strong>{{ $agenda->estado ? 'Activa' : 'Inactiva' }}</strong>
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('superadmin.catalogo-ods.agendas.update', $agenda) }}"
            class="ods-agenda-edit__form"
        >
            @csrf
            @method('PUT')

            <label>
                <span>Nombre de la agenda</span>
                <input
                    type="text"
                    name="nombre"
                    value="{{ old('nombre', $agenda->nombre) }}"
                    maxlength="150"
                    required
                >
                @error('nombre')
                    <small>{{ $message }}</small>
                @enderror
            </label>

            <label>
                <span>Año inicial</span>
                <input
                    type="number"
                    name="anio_inicio"
                    value="{{ old('anio_inicio', $agenda->anio_inicio) }}"
                    min="1900"
                    max="2200"
                    required
                >
                @error('anio_inicio')
                    <small>{{ $message }}</small>
                @enderror
            </label>

            <label>
                <span>Año final</span>
                <input
                    type="number"
                    name="anio_fin"
                    value="{{ old('anio_fin', $agenda->anio_fin) }}"
                    min="1900"
                    max="2200"
                    required
                >
                @error('anio_fin')
                    <small>{{ $message }}</small>
                @enderror
            </label>

            <label class="ods-agenda-edit__wide">
                <span>Descripción</span>
                <textarea name="descripcion" rows="3" maxlength="2000">{{ old('descripcion', $agenda->descripcion) }}</textarea>
                @error('descripcion')
                    <small>{{ $message }}</small>
                @enderror
            </label>

            {{-- Guardar agenda, abrir objetivos y gestionar su inhabilitación --}}
            <div class="ods-agenda-edit__form-actions">
                <button type="submit" class="ods-agenda-edit__button">
                    Guardar cambios
                </button>

                <a
                    href="{{ route('superadmin.catalogo-ods.agendas.show', $agenda) }}"
                    class="ods-agenda-edit__button ods-agenda-edit__button--secondary"
                >
                    Ver agenda
                </a>

                <a
                    href="{{ route('superadmin.catalogo-ods.agendas.objetivos', $agenda) }}"
                    class="ods-agenda-edit__button ods-agenda-edit__button--outline"
                >
                    {{ $agenda->objetivos_count > 0 ? 'Actualizar objetivos' : 'Agregar objetivos' }}
                    ({{ number_format($agenda->objetivos_count) }})
                </a>
            </div>
        </form>
    </section>
</main>
@endsection
