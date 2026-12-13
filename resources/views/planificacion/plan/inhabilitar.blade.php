@extends('layouts.app-simple')
@section('title', 'Inhabilitar Plan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/plan.css') }}?v={{ filemtime(public_path('css/modules/plan.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" class="plan-inhabilitar__style-001">← Volver</a>
    <h2 class="plan-inhabilitar__style-002">Inhabilitar Plan Institucional</h2>
    <p class="plan-inhabilitar__style-003">Esta acción desactivará el plan. El histórico se preserva.</p>
</div>

<div class="plan-inhabilitar__style-004">
    <div class="plan-inhabilitar__style-005">
        <p class="plan-inhabilitar__style-006">{{ $plan->nombre }}</p>
        <p class="plan-inhabilitar__style-007">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</p>
    </div>

    <form method="POST" action="{{ route('planificacion.plan.inhabilitar', $plan) }}">
        @csrf
        @method('DELETE')
        <div class="plan-inhabilitar__style-008">
            <button type="submit"
                 class="plan-inhabilitar__style-009">
                Confirmar inhabilitación
            </button>
            <a href="{{ route('planificacion.plan.index') }}"
                class="plan-inhabilitar__style-010">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection