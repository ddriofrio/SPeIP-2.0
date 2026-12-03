@extends('layouts.app-simple')
@section('title', 'Detalle del seguimiento')

@section('content')
<div style="max-width:760px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('planificacion.seguimiento.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver a seguimientos</a>
        <h2 style="font-size:1.2rem;font-weight:700;color:#1A3A5C;margin-top:0.35rem;">Detalle del seguimiento</h2>
    </div>

    <div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem;">
            <div>
                <p style="font-size:0.7rem;font-weight:700;color:#64748B;text-transform:uppercase;">Proyecto</p>
                <p style="font-size:1rem;font-weight:700;color:#1A3A5C;margin-top:0.2rem;">{{ $seguimiento->proyecto->nombre }}</p>
            </div>
            <span style="background:#FEF3C7;color:#92400E;font-size:0.75rem;font-weight:700;padding:0.3rem 0.7rem;border-radius:100px;">
                {{ str_replace('_', ' ', ucfirst($seguimiento->estado_informe->value)) }}
            </span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;">
            <div>
                <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Módulo</p>
                <p style="font-size:0.9rem;font-weight:600;color:#1A3A5C;margin-top:0.2rem;">{{ ucfirst($seguimiento->tipo_modulo->value) }}</p>
            </div>
            <div>
                <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Avance físico</p>
                <p style="font-size:1.2rem;font-weight:800;color:#1A3A5C;margin-top:0.2rem;">{{ number_format((float) $seguimiento->avance_fisico, 2) }}%</p>
            </div>
            <div>
                <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Fecha del informe</p>
                <p style="font-size:0.9rem;color:#334155;margin-top:0.2rem;">{{ $seguimiento->fecha_seguimiento->format('d/m/Y') }}</p>
            </div>
            @if($seguimiento->meta)
                <div>
                    <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Meta</p>
                    <p style="font-size:0.9rem;color:#334155;margin-top:0.2rem;">{{ $seguimiento->meta->nombre_meta }}</p>
                </div>
            @endif
            @if($seguimiento->indicador)
                <div>
                    <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Indicador</p>
                    <p style="font-size:0.9rem;color:#334155;margin-top:0.2rem;">{{ $seguimiento->indicador->nombre_indicador }}</p>
                </div>
            @endif
        </div>

        <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid #E2E8F0;">
            <p style="font-size:0.7rem;color:#64748B;text-transform:uppercase;">Observaciones</p>
            <p style="font-size:0.9rem;color:#334155;margin-top:0.3rem;white-space:pre-line;">{{ $seguimiento->observaciones ?: 'Sin observaciones registradas.' }}</p>
        </div>

        <p style="font-size:0.72rem;color:#94A3B8;margin-top:1rem;">Registrado por {{ $seguimiento->usuario->nombre_completo }}</p>
    </div>
</div>
@endsection
