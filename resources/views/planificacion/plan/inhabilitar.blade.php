@extends('layouts.app-simple')
@section('title', 'Inhabilitar Plan')

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver</a>
    <h2 style="font-size:1.1rem;font-weight:700;color:#DC2626;margin-top:0.25rem;">Inhabilitar Plan Institucional</h2>
    <p style="font-size:0.75rem;color:#718096;">Esta acción desactivará el plan. El histórico se preserva.</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;max-width:500px;">
    <div style="background:#FEF2F2;border:1px solid #FCA5A5;border-radius:8px;padding:0.75rem 1rem;margin-bottom:1.25rem;">
        <p style="font-size:0.875rem;font-weight:600;color:#991B1B;margin:0;">{{ $plan->nombre }}</p>
        <p style="font-size:0.75rem;color:#DC2626;margin:0;">{{ $plan->anio_inicio }} — {{ $plan->anio_fin }}</p>
    </div>

    <form method="POST" action="{{ route('planificacion.plan.inhabilitar', $plan) }}">
        @csrf
        @method('DELETE')
        <div style="margin-top:1.25rem;display:flex;gap:0.75rem;">
            <button type="submit"
                style="background:#DC2626;color:white;font-weight:700;font-size:0.875rem;padding:0.6rem 1.5rem;border:none;border-radius:10px;cursor:pointer;">
                Confirmar inhabilitación
            </button>
            <a href="{{ route('planificacion.plan.index') }}"
               style="font-size:0.875rem;color:#64748B;padding:0.6rem 1rem;border:1px solid #d1d5db;border-radius:10px;text-decoration:none;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection