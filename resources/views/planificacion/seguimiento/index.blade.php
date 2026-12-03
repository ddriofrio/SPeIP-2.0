@extends('layouts.app-simple')
@section('title', 'Seguimientos')

@section('content')
<div style="margin-bottom:1.25rem;">
    <h2 style="font-size:1.15rem;font-weight:700;color:#1A3A5C;">Mis seguimientos</h2>
    <p style="font-size:0.8rem;color:#718096;margin-top:0.25rem;">Historial de avances registrados en tus proyectos.</p>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%;font-size:0.85rem;border-collapse:collapse;min-width:680px;">
            <thead>
                <tr style="background:#1A3A5C;color:white;">
                    <th style="padding:0.75rem 1rem;text-align:left;">Fecha</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Proyecto</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Módulo</th>
                    <th style="padding:0.75rem 1rem;text-align:right;">Avance</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Estado</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seguimientos as $seguimiento)
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:0.7rem 1rem;color:#475569;">{{ $seguimiento->fecha_seguimiento->format('d/m/Y') }}</td>
                        <td style="padding:0.7rem 1rem;color:#1A3A5C;font-weight:600;">{{ $seguimiento->proyecto->nombre }}</td>
                        <td style="padding:0.7rem 1rem;color:#475569;">
                            {{ ucfirst($seguimiento->tipo_modulo->value) }}
                            @if($seguimiento->meta) · {{ $seguimiento->meta->nombre_meta }} @endif
                            @if($seguimiento->indicador) · {{ $seguimiento->indicador->nombre_indicador }} @endif
                        </td>
                        <td style="padding:0.7rem 1rem;text-align:right;font-weight:700;color:#1A3A5C;">{{ number_format((float) $seguimiento->avance_fisico, 2) }}%</td>
                        <td style="padding:0.7rem 1rem;color:#64748B;">{{ str_replace('_', ' ', ucfirst($seguimiento->estado_informe->value)) }}</td>
                        <td style="padding:0.7rem 1rem;"><a href="{{ route('planificacion.seguimiento.show', $seguimiento) }}" style="color:#2563EB;text-decoration:none;font-weight:600;">Ver</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:2rem;text-align:center;color:#718096;">Todavía no has registrado seguimientos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:1rem;">{{ $seguimientos->links() }}</div>
@endsection
