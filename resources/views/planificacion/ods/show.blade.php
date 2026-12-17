@extends('layouts.app-simple')
@section('title', 'Detalle ODS')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/ods.css') }}?v={{ filemtime(public_path('css/modules/ods.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.ods.index') }}" class="ods-show__style-001">← Volver</a>
    <h2 class="ods-show__style-002">ODS {{ $od->numero }}: {{ $od->nombre }}</h2>
</div>

<div class="ods-show__style-003">
    <div class="ods-show__style-004">

        <div>
            <p class="ods-show__style-005">Número</p>
            <p class="ods-show__style-006">{{ $od->numero }}</p>
        </div>

        <div>
            <p class="ods-show__style-005">Estado</p>
            @if($od->estado)
                <span class="ods-show__style-007">Activo</span>
            @else
                <span class="ods-show__style-008">Inactivo</span>
            @endif
        </div>

        @if(auth()->user()->esSuperAdmin())
            <div>
                <p class="ods-show__style-005">Entidad</p>
                <p class="ods-show__style-010">
                    {{ $od->user?->entidad?->razon_social ?? 'Sin entidad asignada' }}
                </p>
            </div>
        @endif

        <div class="ods-show__style-009">
            <p class="ods-show__style-005">Nombre</p>
            <p class="ods-show__style-010">{{ $od->nombre }}</p>
        </div>

        @if($od->descripcion)
        <div class="ods-show__style-009">
            <p class="ods-show__style-005">Descripción de la entidad</p>
            <p class="ods-show__style-011">{{ $od->descripcion }}</p>
        </div>
        @endif

    </div>

    <div class="ods-show__style-012">
        @if(auth()->user()->esOperativo())
<a href="{{ route('planificacion.ods.edit', $od) }}"
            class="ods-show__style-013">
            Editar
        </a>
@endif
        @if(auth()->user()->esOperativo())
<form method="POST" action="{{ route('planificacion.ods.destroy', $od) }}"
              onsubmit="return confirm('¿Eliminar este ODS?');">
            @csrf @method('DELETE')
            <button type="submit"
                 class="ods-show__style-014">
                Eliminar
            </button>
        </form>
@endif
    </div>
</div>

{{-- Metas oficiales seleccionadas --}}
<div class="ods-show__style-015">
    <div class="ods-show__style-016">
        <h3 class="ods-show__style-017">Metas de la Agenda 2030 ({{ $od->metasSeleccionadas->count() }})</h3>
    </div>
    @forelse($od->metasSeleccionadas as $meta)
        <div class="ods-show__style-018">
            <span class="ods-show__style-019">Meta {{ $meta->codigo }}</span> — {{ $meta->descripcion }}
        </div>
    @empty
        <p class="ods-show__style-020">Este ODS no tiene metas seleccionadas aún.</p>
    @endforelse
</div>
@endsection
