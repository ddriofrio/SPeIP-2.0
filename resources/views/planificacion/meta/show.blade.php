@extends('layouts.app-simple')
@section('title', 'Detalle Meta')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/meta.css') }}?v={{ filemtime(public_path('css/modules/meta.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.meta.index') }}" class="meta-show__style-001">← Volver</a>
    <h2 class="meta-show__style-002">{{ $meta->nombre_meta }}</h2>
</div>

<div class="meta-show__style-003">
    <div class="meta-show__style-004">
        <div>
            <p class="meta-show__style-005">Proyecto</p>
            <p class="meta-show__style-006">{{ $meta->proyecto->nombre }}</p>
        </div>
        <div>
            <p class="meta-show__style-005">OEI</p>
            <p class="meta-show__style-006">{{ $meta->oei->nombre }}</p>
        </div>
    </div>

    <div class="meta-show__style-007">
        <div>
            <p class="meta-show__style-005">Línea base</p>
            <p class="meta-show__style-008">{{ $meta->linea_base }}</p>
        </div>
        <div>
            <p class="meta-show__style-005">Valor actual</p>
            <p class="meta-show__style-009">{{ $meta->valor_actual }}</p>
        </div>
        <div>
            <p class="meta-show__style-005">Valor esperado</p>
            <p class="meta-show__style-010">{{ $meta->valor_esperado }}</p>
        </div>
    </div>

    @if($meta->descripcion)
    <div class="meta-show__style-011">
        <p class="meta-show__style-005">Descripción</p>
        <p class="meta-show__style-012">{{ $meta->descripcion }}</p>
    </div>
    @endif

    <div class="meta-show__style-013">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.meta.edit', $meta) }}"
            class="meta-show__style-014">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.meta.destroy', $meta) }}"
              onsubmit="return confirm('¿Eliminar esta meta?');">
            @csrf @method('DELETE')
            <button type="submit"
                 class="meta-show__style-015">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

<div class="meta-show__style-003">
    <h3 class="meta-show__style-016">Actualizar valor actual (seguimiento)</h3>
    @if(auth()->user()->esOperativo())
        <form method="POST" action="{{ route('planificacion.meta.actualizarValor', $meta) }}" class="meta-show__style-017">
            @csrf
            <div class="meta-show__style-018">
                <label class="meta-show__style-019">Nuevo valor actual</label>
                <input type="number" step="0.01" name="valor_actual" value="{{ $meta->valor_actual }}"
                     class="meta-show__style-020">
            </div>
            <button type="submit"
                 class="meta-show__style-021">
                Actualizar
            </button>
        </form>
    @endif
</div>

<div class="meta-show__style-022">
    <h3 class="meta-show__style-016">Indicador que la mide</h3>

    @if($meta->indicador)
        <p class="meta-show__style-006">{{ $meta->indicador->nombre_indicador }}</p>
        <p class="meta-show__style-023">{{ $meta->indicador->tipo_indicador }} · {{ $meta->indicador->unidad_medida }}</p>
        <a href="{{ route('planificacion.indicador.show', $meta->indicador) }}"
            class="meta-show__style-024">
            Ver detalle del indicador →
        </a>
    @else
        <p class="meta-show__style-025">
            Esta meta todavía no tiene un indicador asociado.
            @if(auth()->user()->esOperativo())
                <a href="{{ route('planificacion.indicador.create', ['meta_id' => $meta->id]) }}" class="meta-show__style-026">Registrar indicador</a>
            @endif
        </p>
    @endif
</div>
@endsection
