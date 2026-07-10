@extends('layouts.app-simple')
@section('title', 'Indicadores')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Indicadores</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Indicadores registrados por meta</p>
    </div>
    <a href="{{ route('planificacion.indicador.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nuevo Indicador
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Meta</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Tipo</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Unidad</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($indicadores as $indicador)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-weight:600;color:#1A3A5C;">{{ $indicador->nombre_indicador }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $indicador->meta->nombre_meta }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $indicador->meta->oei->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $indicador->tipo_indicador }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $indicador->unidad_medida }}</td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.indicador.show', $indicador) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            <a href="{{ route('planificacion.indicador.edit', $indicador) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                            <form method="POST" action="{{ route('planificacion.indicador.destroy', $indicador) }}"
                                  onsubmit="return confirm('¿Eliminar este indicador?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:2rem;text-align:center;color:#718096;">
                        No tienes indicadores registrados. <a href="{{ route('planificacion.indicador.create') }}" style="color:#1A3A5C;font-weight:600;">Agregar el primero</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
