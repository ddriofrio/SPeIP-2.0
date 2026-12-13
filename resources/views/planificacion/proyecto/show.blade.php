@extends('layouts.app-simple')
@section('title', 'Detalle Proyecto')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/proyecto.css') }}?v={{ filemtime(public_path('css/modules/proyecto.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.proyecto.index') }}" class="proyecto-show__style-001">← Volver</a>
    <h2 class="proyecto-show__style-002">{{ $proyecto->cup }}</h2>
    <p class="proyecto-show__style-003">{{ $proyecto->nombre }}</p>
</div>

<div class="proyecto-show__style-004">
    <div class="proyecto-show__style-005">

        <div class="proyecto-show__style-006">
            <p class="proyecto-show__style-007">OEI vinculado</p>
            <p class="proyecto-show__style-008">{{ $proyecto->oei->nombre ?? '—' }}</p>
            <p class="proyecto-show__style-003">
                OPND: Objetivo {{ $proyecto->oei->opnd->numero ?? '—' }} —
                Plan: {{ $proyecto->oei->opnd->plan->nombre ?? '—' }}
            </p>
        </div>

        <div>
            <p class="proyecto-show__style-007">Tipo</p>
            <span class="proyecto-show__style-009">
                {{ \App\Models\Proyecto::tipos()[$proyecto->tipo_proyecto] ?? $proyecto->tipo_proyecto }}
            </span>
        </div>

        <div>
            <p class="proyecto-show__style-007">Monto total</p>
            <p class="proyecto-show__style-008">${{ number_format($proyecto->monto_total, 2) }}</p>
        </div>

        <div>
            <p class="proyecto-show__style-007">Fecha inicio</p>
            <p class="proyecto-show__style-010">{{ $proyecto->fecha_inicio->format('d/m/Y') }}</p>
        </div>

        <div>
            <p class="proyecto-show__style-007">Fecha fin</p>
            <p class="proyecto-show__style-010">{{ $proyecto->fecha_fin->format('d/m/Y') }}</p>
        </div>

        <div>
            <p class="proyecto-show__style-007">Duración</p>
            <p class="proyecto-show__style-010">{{ $proyecto->duracion }} meses</p>
        </div>

        <div>
            <p class="proyecto-show__style-007">Estado</p>
            @if($proyecto->estado)
                <span class="proyecto-show__style-011">Activo</span>
            @else
                <span class="proyecto-show__style-012">Inactivo</span>
            @endif
        </div>

        <div class="proyecto-show__style-006">
            <p class="proyecto-show__style-007">Descripción</p>
            <p class="proyecto-show__style-013">{{ $proyecto->descripcion }}</p>
        </div>

    </div>

    <div class="proyecto-show__style-014">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.edit', $proyecto) }}"
            class="proyecto-show__style-015">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.proyecto.inhabilitarForm', $proyecto) }}"
            class="proyecto-show__style-016">
            Inhabilitar
        </a>
@endif
    </div>
</div>

{{-- Metas del proyecto --}}
<div class="proyecto-show__style-017">
    <div class="proyecto-show__style-018">
        <h3 class="proyecto-show__style-019">Metas ({{ $proyecto->metas->count() }})</h3>
    </div>
    @forelse($proyecto->metas as $meta)
        <div class="proyecto-show__style-020">
            <span>{{ $meta->nombre_meta }}</span>
            <a href="{{ route('planificacion.meta.show', $meta) }}"
                class="proyecto-show__style-021">
                Ver
            </a>
        </div>
    @empty
        <p class="proyecto-show__style-022">No hay metas vinculadas aún.</p>
    @endforelse
</div>
@endsection
