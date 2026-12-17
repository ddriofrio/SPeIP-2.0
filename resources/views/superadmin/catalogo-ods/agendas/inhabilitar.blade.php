@extends('layouts.app-simple')

@section('title', 'Inhabilitar agenda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/catalogo-ods.css') }}?v={{ filemtime(public_path('css/modules/catalogo-ods.css')) }}">
@endpush

@section('content')
<main class="ods-agenda-form">
    <header class="ods-agenda-form__header">
        <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-form__back">← Volver a agendas</a>
        <span class="ods-agenda-form__eyebrow">Cambio de estado</span>
        <h1>Inhabilitar agenda</h1>
        <p>La agenda dejará de estar disponible para nuevas alineaciones. Sus ODS, metas y registros institucionales se conservarán.</p>
    </header>

    <section class="ods-agenda-form__panel">
        <p class="ods-agenda-form__confirmation"><strong>{{ $agenda->nombre }}</strong> · {{ $agenda->anio_inicio }}–{{ $agenda->anio_fin }}</p>

        <form method="POST" action="{{ route('superadmin.catalogo-ods.agendas.inhabilitar', $agenda) }}" class="ods-agenda-form__actions">
            @csrf
            <button type="submit" class="ods-agenda-form__button ods-agenda-form__button--danger">Confirmar inhabilitación</button>
            <a href="{{ route('superadmin.catalogo-ods.agendas.index') }}" class="ods-agenda-form__button ods-agenda-form__button--secondary">Cancelar</a>
        </form>
    </section>
</main>
@endsection
