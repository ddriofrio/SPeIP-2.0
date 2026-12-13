@extends('layouts.app-simple')
@section('title', 'Detalle OPND')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/opnd.css') }}?v={{ filemtime(public_path('css/modules/opnd.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.opnd.index') }}" class="opnd-show__style-001">← Volver</a>
    <h2 class="opnd-show__style-002">
        Objetivo {{ $opnd->numero }}: {{ Str::limit($opnd->nombre, 60) }}
    </h2>
    <p class="opnd-show__style-003">Eje: {{ $opnd->eje }}</p>
</div>

<div class="opnd-show__style-004">
    <div class="opnd-show__style-005">
        <div>
            <p class="opnd-show__style-006">Plan</p>
            <p class="opnd-show__style-007">{{ $opnd->plan->nombre ?? '—' }}</p>
        </div>
        <div>
            <p class="opnd-show__style-006">Eje</p>
            <p class="opnd-show__style-007">{{ $opnd->eje }}</p>
        </div>
        <div class="opnd-show__style-008">
            <p class="opnd-show__style-006">Objetivo</p>
            <p class="opnd-show__style-009">Objetivo {{ $opnd->numero }}: {{ $opnd->nombre }}</p>
        </div>
        @if($opnd->descripcion)
        <div class="opnd-show__style-008">
            <p class="opnd-show__style-006">Descripción de la entidad</p>
            <p class="opnd-show__style-009">{{ $opnd->descripcion }}</p>
        </div>
        @endif
    </div>

    <div class="opnd-show__style-010">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.opnd.edit', $opnd) }}"
            class="opnd-show__style-011">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.opnd.destroy', $opnd) }}"
              onsubmit="return confirm('¿Eliminar este objetivo?');">
            @csrf @method('DELETE')
            <button type="submit"
                 class="opnd-show__style-012">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

<div class="opnd-show__style-013">
    <div class="opnd-show__style-014">
        <h3 class="opnd-show__style-015">OEI vinculados ({{ $opnd->oeis->count() }})</h3>
    </div>
    @forelse($opnd->oeis as $oei)
        <div class="opnd-show__style-016">
            <span>{{ $oei->nombre }}</span>
            <a href="{{ route('planificacion.oei.show', $oei) }}"
                class="opnd-show__style-017">
                Ver
            </a>
        </div>
    @empty
        <p class="opnd-show__style-018">No hay OEI vinculados aún.</p>
    @endforelse
</div>

@endsection