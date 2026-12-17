@extends('layouts.app-simple')

@section('title', 'Registrar agenda ODS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-agenda-form">
    <header class="ods-agenda-form__header">
        <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-form__back">← Volver a agendas</a>
        <span class="ods-agenda-form__eyebrow">Catálogo oficial</span>
        <h1>Registrar agenda</h1>
        <p>Al registrarla quedará activa y la agenda vigente pasará a inactiva. Después podrás agregar sus objetivos ODS y metas.</p>
    </header>

    <section class="ods-agenda-form__panel">
        <form method="POST" action="{{ route('superadmin.catalogo-ods.agendas.store') }}" class="ods-agenda-form__grid">
            @csrf

            <label>
                <span>Nombre de la agenda</span>
                <input name="nombre" value="{{ old('nombre') }}" required maxlength="150" autofocus>
                @error('nombre')<small>{{ $message }}</small>@enderror
            </label>

            <label>
                <span>Año inicial</span>
                <input type="number" name="anio_inicio" value="{{ old('anio_inicio') }}" min="1900" max="2200" required>
                @error('anio_inicio')<small>{{ $message }}</small>@enderror
            </label>

            <label>
                <span>Año final</span>
                <input type="number" name="anio_fin" value="{{ old('anio_fin') }}" min="1900" max="2200" required>
                @error('anio_fin')<small>{{ $message }}</small>@enderror
            </label>

            <label class="ods-agenda-form__wide">
                <span>Descripción</span>
                <textarea name="descripcion" rows="3" maxlength="2000">{{ old('descripcion') }}</textarea>
                @error('descripcion')<small>{{ $message }}</small>@enderror
            </label>

            <div class="ods-agenda-form__actions">
                <button type="submit" class="ods-agenda-form__button">Registrar agenda</button>
                <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-form__button ods-agenda-form__button--secondary">Cancelar</a>
            </div>
        </form>
    </section>
</main>
@endsection
