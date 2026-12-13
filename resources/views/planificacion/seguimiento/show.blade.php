@extends('layouts.app-simple')
@section('title', 'Detalle del seguimiento')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/seguimiento.css') }}?v={{ filemtime(public_path('css/modules/seguimiento.css')) }}">
@endpush

@section('content')
<div class="seguimiento-show__style-001">
    <div class="seguimiento-show__style-002">
        <a href="{{ route('planificacion.seguimiento.index') }}" class="seguimiento-show__style-003">← Volver a seguimientos</a>
        <h2 class="seguimiento-show__style-004">Detalle del seguimiento</h2>
        @if(auth()->user()->esRevisorInstitucional())
            <div class="seguimiento-show__style-005">
                <a href="{{ route('planificacion.seguimiento.edit', $seguimiento) }}" class="seguimiento-show__style-006">Editar</a>
                <form method="POST" action="{{ route('planificacion.seguimiento.destroy', $seguimiento) }}" onsubmit="return confirm('¿Eliminar este seguimiento?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="seguimiento-show__style-007">Eliminar</button>
                </form>
            </div>
        @endif
    </div>

    <div class="seguimiento-show__style-008">
        <div class="seguimiento-show__style-009">
            <div>
                <p class="seguimiento-show__style-010">Proyecto</p>
                <p class="seguimiento-show__style-011">{{ $seguimiento->proyecto->nombre }}</p>
            </div>
            <span class="seguimiento-show__status seguimiento-show__status--{{ str_replace('_', '-', $seguimiento->estado_informe->value) }}">
                {{ $seguimiento->estado_informe->etiqueta() }}
            </span>
        </div>

        <div class="seguimiento-show__style-012">
            <div>
                <p class="seguimiento-show__style-013">Módulo</p>
                <p class="seguimiento-show__style-014">{{ ucfirst($seguimiento->tipo_modulo->value) }}</p>
            </div>
            <div>
                <p class="seguimiento-show__style-013">Avance físico</p>
                <p class="seguimiento-show__style-015">{{ number_format((float) $seguimiento->avance_fisico, 2) }}%</p>
            </div>
            <div>
                <p class="seguimiento-show__style-013">Fecha del informe</p>
                <p class="seguimiento-show__style-016">{{ $seguimiento->fecha_seguimiento->format('d/m/Y') }}</p>
            </div>
            @if($seguimiento->meta)
                <div>
                    <p class="seguimiento-show__style-013">Meta</p>
                    <p class="seguimiento-show__style-016">{{ $seguimiento->meta->nombre_meta }}</p>
                </div>
            @endif
            @if($seguimiento->indicador)
                <div>
                    <p class="seguimiento-show__style-013">Indicador</p>
                    <p class="seguimiento-show__style-016">{{ $seguimiento->indicador->nombre_indicador }}</p>
                </div>
            @endif
        </div>

        <div class="seguimiento-show__style-017">
            <p class="seguimiento-show__style-013">Observaciones</p>
            <p class="seguimiento-show__style-018">{{ $seguimiento->observaciones ?: 'Sin observaciones registradas.' }}</p>
        </div>

        @if($seguimiento->imagenes)
            <div class="seguimiento-show__style-017">
                <p class="seguimiento-show__style-019">Imágenes de evidencia</p>
                <div class="seguimiento-show__style-020">
                    @foreach($seguimiento->imagenes as $indice => $imagen)
                        <a href="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" target="_blank" rel="noopener">
                            <img src="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" alt="Evidencia del seguimiento" class="seguimiento-show__style-021">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <p class="seguimiento-show__style-022">Registrado por {{ $seguimiento->usuario->nombre_completo }} (revisor institucional)</p>
    </div>
</div>
@endsection
