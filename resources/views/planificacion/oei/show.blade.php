@extends('layouts.app-simple')
@section('title', 'Detalle OEI')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/oei.css') }}?v={{ filemtime(public_path('css/modules/oei.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.oei.index') }}" class="oei-show__style-001">← Volver</a>
    <h2 class="oei-show__style-002">{{ $oei->nombre }}</h2>
</div>

<div class="oei-show__style-003">
    <div class="oei-show__style-004">

        <div class="oei-show__style-005">
            <p class="oei-show__style-006">OPND vinculado</p>
            <p class="oei-show__style-007">
                Objetivo {{ $oei->opnd->numero ?? '—' }}: {{ $oei->opnd->nombre ?? '—' }}
            </p>
            <p class="oei-show__style-008">Plan: {{ $oei->opnd->plan->nombre ?? '—' }}</p>
        </div>

        @if($oei->descripcion)
        <div class="oei-show__style-005">
            <p class="oei-show__style-006">Descripción</p>
            <p class="oei-show__style-009">{{ $oei->descripcion }}</p>
        </div>
        @endif

    </div>

    <div class="oei-show__style-010">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.oei.edit', $oei) }}"
            class="oei-show__style-011">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.oei.destroy', $oei) }}"
              onsubmit="return confirm('¿Eliminar este OEI?');">
            @csrf @method('DELETE')
            <button type="submit"
                 class="oei-show__style-012">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

{{-- Proyectos del OEI --}}
<div class="oei-show__style-013">
    <div class="oei-show__style-014">
        <h3 class="oei-show__style-015">Proyectos ({{ $oei->proyectos->count() }})</h3>
    </div>
    @forelse($oei->proyectos as $proyecto)
        <div class="oei-show__style-016">
            <span>
                <span class="oei-show__style-017">{{ $proyecto->cup }}</span>
                — {{ $proyecto->nombre }}
            </span>
            <a href="{{ route('planificacion.proyecto.show', $proyecto) }}"
                class="oei-show__style-018">
                Ver
            </a>
        </div>
    @empty
        <p class="oei-show__style-019">No hay proyectos vinculados aún.</p>
    @endforelse
</div>
@endsection