@extends('layouts.app-simple')
@section('title', 'Detalle Indicador')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/indicador.css') }}?v={{ filemtime(public_path('css/modules/indicador.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.indicador.index') }}" class="indicador-show__style-001">← Volver</a>
    <h2 class="indicador-show__style-002">{{ $indicador->nombre_indicador }}</h2>
</div>

<div class="indicador-show__style-003">
    <div class="indicador-show__style-004">

        <div>
            <p class="indicador-show__style-005">Meta</p>
            <p class="indicador-show__style-006">{{ $indicador->meta->nombre_meta }}</p>
        </div>

        <div>
            <p class="indicador-show__style-005">OEI</p>
            <p class="indicador-show__style-006">{{ $indicador->meta->oei->nombre }}</p>
        </div>

        <div>
            <p class="indicador-show__style-005">Tipo (patrón)</p>
            <p class="indicador-show__style-006">{{ $indicador->tipo_indicador }}</p>
        </div>

        <div>
            <p class="indicador-show__style-005">Unidad de medida</p>
            <p class="indicador-show__style-006">{{ $indicador->unidad_medida }}</p>
        </div>

        @if($indicador->descripcion)
        <div class="indicador-show__style-007">
            <p class="indicador-show__style-005">Descripción</p>
            <p class="indicador-show__style-008">{{ $indicador->descripcion }}</p>
        </div>
        @endif

    </div>

    <div class="indicador-show__style-009">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.indicador.edit', $indicador) }}"
            class="indicador-show__style-010">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.indicador.destroy', $indicador) }}"
              onsubmit="return confirm('¿Eliminar este indicador?');">
            @csrf @method('DELETE')
            <button type="submit"
                 class="indicador-show__style-011">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

<div class="indicador-show__style-012">
    <h3 class="indicador-show__style-013">Meta que mide</h3>
    <div class="indicador-show__style-014">
        <div>
            <p class="indicador-show__style-005">Línea base</p>
            <p class="indicador-show__style-015">{{ $indicador->meta->linea_base }}</p>
        </div>
        <div>
            <p class="indicador-show__style-005">Valor actual</p>
            <p class="indicador-show__style-016">{{ $indicador->meta->valor_actual }}</p>
        </div>
        <div>
            <p class="indicador-show__style-005">Valor esperado</p>
            <p class="indicador-show__style-017">{{ $indicador->meta->valor_esperado }}</p>
        </div>
    </div>
    <a href="{{ route('planificacion.meta.show', $indicador->meta) }}"
        class="indicador-show__style-018">
        Ver detalle de la meta →
    </a>
</div>
@endsection
