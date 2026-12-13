@extends('layouts.app-simple')
@section('title', 'Inhabilitar Proyecto')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/proyecto.css') }}?v={{ filemtime(public_path('css/modules/proyecto.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" class="proyecto-inhabilitar__style-001">← Volver</a>
    <h2 class="proyecto-inhabilitar__style-002">Inhabilitar Proyecto</h2>
    <p class="proyecto-inhabilitar__style-003">Esta acción desactivará el proyecto. El histórico se preserva.</p>
</div>

<div class="proyecto-inhabilitar__style-004">
    <div class="proyecto-inhabilitar__style-005">
        <p class="proyecto-inhabilitar__style-006">{{ $proyecto->cup }}</p>
        <p class="proyecto-inhabilitar__style-007">{{ $proyecto->nombre }}</p>
    </div>

    <form method="POST" action="{{ route('planificacion.proyecto.inhabilitar', $proyecto) }}">
        @csrf @method('DELETE')
        <div class="proyecto-inhabilitar__style-008">
            <button type="submit"
                 class="proyecto-inhabilitar__style-009">
                Confirmar inhabilitación
            </button>
            <a href="{{ route('planificacion.proyecto.index') }}"
                class="proyecto-inhabilitar__style-010">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection