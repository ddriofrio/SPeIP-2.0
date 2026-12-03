@extends('layouts.app-simple')
@section('title', 'Seguimientos')

@section('content')
<div style="margin-bottom:1.25rem;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
    <div>
        <h2 style="font-size:1.15rem;font-weight:700;color:#1A3A5C;">{{ auth()->user()->esOperativo() ? 'Estado de mis seguimientos' : 'Seguimientos de planificación' }}</h2>
        <p style="font-size:0.8rem;color:#718096;margin-top:0.25rem;">
            {{ auth()->user()->esOperativo() ? 'Consulta el avance y las observaciones de revisión de tus proyectos.' : 'Historial de avances y revisiones de la planificación.' }}
        </p>
    </div>
    @if(auth()->user()->esRevisorInstitucional())
        <a href="{{ route('planificacion.seguimiento.create') }}" style="display:inline-flex;align-items:center;gap:0.45rem;background:#1A3A5C;color:white;text-decoration:none;font-size:0.85rem;font-weight:700;padding:0.65rem 1rem;border-radius:8px;">
            <span aria-hidden="true">＋</span> Registrar seguimiento
        </a>
    @endif
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.25rem;margin-bottom:1.25rem;">
    <form method="GET" action="{{ route('planificacion.seguimiento.index') }}">
        @include('planificacion.partials.filtro_entidad')
        <div style="display:flex;gap:0.75rem;align-items:flex-end;flex-wrap:wrap;">
            <div style="flex:1;min-width:220px;">
                <label for="valor" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Buscar proyecto, meta o indicador</label>
                <input id="valor" name="valor" type="search" value="{{ request('valor') }}" placeholder="Escribe un nombre, CUP u observación"
                    style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.85rem;box-sizing:border-box;">
            </div>
            <div style="flex:1;min-width:190px;">
                <label for="proyecto_id" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Proyecto</label>
                <select id="proyecto_id" name="proyecto_id" style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.85rem;background:white;">
                    <option value="">Todos los proyectos</option>
                    @foreach($proyectos as $proyecto)
                        <option value="{{ $proyecto->id }}" @selected(request('proyecto_id') == $proyecto->id)>{{ $proyecto->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1;min-width:160px;">
                <label for="tipo_modulo" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Módulo</label>
                <select id="tipo_modulo" name="tipo_modulo" style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.85rem;background:white;">
                    <option value="">Todos</option>
                    @foreach(\App\Enums\TipoModuloSeguimiento::cases() as $tipo)
                        <option value="{{ $tipo->value }}" @selected(request('tipo_modulo') === $tipo->value)>{{ ucfirst($tipo->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1;min-width:170px;">
                <label for="estado_informe" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Estado</label>
                <select id="estado_informe" name="estado_informe" style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.55rem 0.75rem;font-size:0.85rem;background:white;">
                    <option value="">Todos los estados</option>
                    @foreach(\App\Enums\EstadoSeguimiento::cases() as $estado)
                        <option value="{{ $estado->value }}" @selected(request('estado_informe') === $estado->value)>{{ $estado->etiqueta() }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width:145px;">
                <label for="fecha_desde" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Desde</label>
                <input id="fecha_desde" name="fecha_desde" type="date" value="{{ request('fecha_desde') }}" style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem;font-size:0.85rem;box-sizing:border-box;">
            </div>
            <div style="min-width:145px;">
                <label for="fecha_hasta" style="display:block;font-size:0.7rem;font-weight:700;color:#1A3A5C;text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.3rem;">Hasta</label>
                <input id="fecha_hasta" name="fecha_hasta" type="date" value="{{ request('fecha_hasta') }}" style="width:100%;border:1.5px solid #d1d5db;border-radius:8px;padding:0.5rem;font-size:0.85rem;box-sizing:border-box;">
            </div>
            <div style="display:flex;gap:0.5rem;">
                <button type="submit" style="background:#1A3A5C;color:white;font-weight:700;font-size:0.8rem;padding:0.55rem 1.25rem;border:0;border-radius:8px;cursor:pointer;">Buscar</button>
                <a href="{{ route('planificacion.seguimiento.index') }}" style="background:#F1F5F9;color:#64748B;font-weight:600;font-size:0.8rem;padding:0.55rem 0.9rem;border:1px solid #d1d5db;border-radius:8px;text-decoration:none;display:inline-flex;align-items:center;">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%;font-size:0.85rem;border-collapse:collapse;min-width:680px;">
            <thead>
                <tr style="background:#1A3A5C;color:white;">
                    <th style="padding:0.75rem 1rem;text-align:left;">Fecha</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Proyecto</th>
                    @if(auth()->user()->esSuperAdmin())<th style="padding:0.75rem 1rem;text-align:left;">Entidad</th>@endif
                    <th style="padding:0.75rem 1rem;text-align:left;">Módulo</th>
                    <th style="padding:0.75rem 1rem;text-align:right;">Avance</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Estado</th>
                    <th style="padding:0.75rem 1rem;text-align:left;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seguimientos as $seguimiento)
                    @php
                        [$estadoFondo, $estadoTexto] = match ($seguimiento->estado_informe->value) {
                            'aprobado' => ['#DCFCE7', '#166534'],
                            'observado' => ['#FEE2E2', '#991B1B'],
                            'en_revision' => ['#FEF3C7', '#92400E'],
                            default => ['#E2E8F0', '#334155'],
                        };
                    @endphp
                    <tr style="border-bottom:1px solid #F1F5F9;">
                        <td style="padding:0.7rem 1rem;color:#475569;">{{ $seguimiento->fecha_seguimiento->format('d/m/Y') }}</td>
                        <td style="padding:0.7rem 1rem;color:#1A3A5C;font-weight:600;">{{ $seguimiento->proyecto->nombre }}</td>
                        @if(auth()->user()->esSuperAdmin())<td style="padding:0.7rem 1rem;color:#475569;">{{ $seguimiento->proyecto->user->entidad->razon_social ?? '—' }}</td>@endif
                        <td style="padding:0.7rem 1rem;color:#475569;">
                            {{ ucfirst($seguimiento->tipo_modulo->value) }}
                            @if($seguimiento->meta) · {{ $seguimiento->meta->nombre_meta }} @endif
                            @if($seguimiento->indicador) · {{ $seguimiento->indicador->nombre_indicador }} @endif
                        </td>
                        <td style="padding:0.7rem 1rem;text-align:right;font-weight:700;color:#1A3A5C;">{{ number_format((float) $seguimiento->avance_fisico, 2) }}%</td>
                        <td style="padding:0.7rem 1rem;"><span style="display:inline-block;background:{{ $estadoFondo }};color:{{ $estadoTexto }};font-size:0.72rem;font-weight:700;padding:0.3rem 0.6rem;border-radius:100px;">{{ $seguimiento->estado_informe->etiqueta() }}</span></td>
                        <td style="padding:0.7rem 1rem;white-space:nowrap;">
                            <a href="{{ route('planificacion.seguimiento.show', $seguimiento) }}" style="color:#2563EB;text-decoration:none;font-weight:600;">Ver</a>
                            @if(auth()->user()->esRevisorInstitucional())
                                <a href="{{ route('planificacion.seguimiento.edit', $seguimiento) }}" style="color:#1A3A5C;text-decoration:none;font-weight:600;margin-left:0.6rem;">Editar</a>
                                <form method="POST" action="{{ route('planificacion.seguimiento.destroy', $seguimiento) }}" style="display:inline;margin-left:0.6rem;" onsubmit="return confirm('¿Eliminar este seguimiento?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:none;border:0;color:#DC2626;font:inherit;font-weight:600;cursor:pointer;padding:0;">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->esSuperAdmin() ? 7 : 6 }}" style="padding:2rem;text-align:center;color:#718096;">No hay seguimientos que coincidan con los filtros seleccionados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:1rem;">{{ $seguimientos->links() }}</div>
@endsection
