@extends('layouts.app-simple')
@section('title', 'Detalle del Plan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/plan.css') }}?v={{ filemtime(public_path('css/modules/plan.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" class="plan-show__style-001">← Volver</a>
    <h2 class="plan-show__style-002">{{ $plan->nombre }}</h2>
    <p class="plan-show__style-003">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</p>
</div>

<div class="plan-show__style-004">
    <div class="plan-show__style-005">
        <div class="plan-show__style-006">
            <p class="plan-show__style-007">Descripción</p>
            <p class="plan-show__style-008">{{ $plan->descripcion ?? '—' }}</p>
        </div>
        <div>
            <p class="plan-show__style-007">Misión</p>
            <p class="plan-show__style-008">{{ $plan->mision ?? '—' }}</p>
        </div>
        <div>
            <p class="plan-show__style-007">Visión</p>
            <p class="plan-show__style-008">{{ $plan->vision ?? '—' }}</p>
        </div>
        <div>
            <p class="plan-show__style-007">Estado</p>
            @if($plan->estado)
                <span class="plan-show__style-009">Activo</span>
            @else
                <span class="plan-show__style-010">Inactivo</span>
            @endif
        </div>
    </div>

    <div class="plan-show__style-011">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.edit', $plan) }}"
            class="plan-show__style-012">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.plan.inhabilitarForm', $plan) }}"
            class="plan-show__style-013">
            Inhabilitar
        </a>
@endif
    </div>
</div>

{{-- OPND del plan --}}
<div class="plan-show__style-014">
    <div class="plan-show__style-015">
        <h3 class="plan-show__style-016">OPND vinculados ({{ $plan->opnds->count() }})</h3>
    </div>
    @forelse($plan->opnds as $opnd)
        <div class="plan-show__style-017">
            <span>Objetivo {{ $opnd->numero }}: {{ $opnd->nombre }}</span>
            <a href="{{ route('planificacion.opnd.show', $opnd) }}"
                class="plan-show__style-018">
                Ver
            </a>
        </div>
    @empty
        <p class="plan-show__style-019">No hay OPND vinculados aún.</p>
    @endforelse
</div>

{{-- ODS a los que contribuye el plan --}}
<div class="plan-show__style-020">
    <div class="plan-show__style-015">
        <h3 class="plan-show__style-016">ODS a los que contribuye ({{ $plan->ods->count() }})</h3>
    </div>
    @forelse($plan->ods as $od)
        <div class="plan-show__style-021">
            ODS {{ $od->numero }}: {{ $od->nombre }}
        </div>
    @empty
        <p class="plan-show__style-019">Este plan no tiene ODS seleccionados aún.</p>
    @endforelse
</div>

@endsection