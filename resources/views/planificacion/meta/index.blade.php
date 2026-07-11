@extends('layouts.app-simple')
@section('title', 'Metas')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
    <div>
        <h2 style="font-size:1.1rem;font-weight:700;color:#1A3A5C;">Metas</h2>
        <p style="font-size:0.75rem;color:#718096;margin-top:2px;">Metas registradas por proyecto</p>
    </div>
    <a href="{{ route('planificacion.meta.create') }}"
       style="background:#1A3A5C;color:white;font-size:0.85rem;font-weight:600;padding:0.5rem 1rem;border-radius:8px;text-decoration:none;">
        + Nueva Meta
    </a>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <table style="width:100%;font-size:0.85rem;border-collapse:collapse;">
        <thead>
            <tr style="background:#1A3A5C;color:white;">
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Nombre</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Proyecto</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">OEI</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Línea base</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Valor actual</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Valor esperado</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Indicador</th>
                <th style="padding:0.75rem 1rem;text-align:left;font-weight:600;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metas as $meta)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td style="padding:0.65rem 1rem;font-weight:600;color:#1A3A5C;">{{ $meta->nombre_meta }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $meta->proyecto->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;font-size:0.8rem;">{{ $meta->oei->nombre }}</td>
                    <td style="padding:0.65rem 1rem;color:#64748B;">{{ $meta->linea_base }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:700;color:#1A3A5C;">{{ $meta->valor_actual }}</td>
                    <td style="padding:0.65rem 1rem;font-weight:700;color:#166534;">{{ $meta->valor_esperado }}</td>
                    <td style="padding:0.65rem 1rem;">
                        @if($meta->indicador)
                            <span style="background:#F0FDF4;color:#166534;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Registrado</span>
                        @else
                            <span style="background:#FFF7ED;color:#C2410C;font-size:0.7rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:100px;">Sin indicador</span>
                        @endif
                    </td>
                    <td style="padding:0.65rem 1rem;">
                        <div style="display:flex;gap:0.75rem;">
                            <a href="{{ route('planificacion.meta.show', $meta) }}" style="font-size:0.75rem;color:#2563EB;text-decoration:none;">Ver</a>
                            <a href="{{ route('planificacion.meta.edit', $meta) }}" style="font-size:0.75rem;color:#C8922A;text-decoration:none;">Editar</a>
                            <form method="POST" action="{{ route('planificacion.meta.destroy', $meta) }}"
                                  onsubmit="return confirm('¿Eliminar esta meta?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.75rem;color:#DC2626;background:none;border:none;cursor:pointer;padding:0;">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:2rem;text-align:center;color:#718096;">
                        No tienes metas registradas. <a href="{{ route('planificacion.meta.create') }}" style="color:#1A3A5C;font-weight:600;">Agregar la primera</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
