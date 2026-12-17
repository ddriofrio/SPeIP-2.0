@extends('layouts.app-simple')
@section('title', 'Editar Plan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/plan.css') }}?v={{ filemtime(public_path('css/modules/plan.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" class="plan-edit__style-001">← Volver</a>
    <h2 class="plan-edit__style-002">Editar Plan Institucional</h2>
</div>

<div class="plan-edit__style-003">
    <form method="POST" action="{{ route('planificacion.plan.update', $plan) }}">
        @csrf
        @method('PUT')
        <div class="plan-edit__style-004">

            <div>
                <label class="plan-edit__style-005">Nombre del plan</label>
                <input type="text" name="nombre" value="{{ old('nombre', $plan->nombre) }}"
                     class="plan-edit__style-006">
                @error('nombre')<p class="plan-edit__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="plan-edit__style-005">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="plan-edit__style-006">{{ old('descripcion', $plan->descripcion) }}</textarea>
            </div>

            <div>
                <label class="plan-edit__style-005">Misión</label>
                <textarea name="mision" rows="3"
                     class="plan-edit__style-006">{{ old('mision', $plan->mision) }}</textarea>
            </div>

            <div>
                <label class="plan-edit__style-005">Visión</label>
                <textarea name="vision" rows="3"
                     class="plan-edit__style-006">{{ old('vision', $plan->vision) }}</textarea>
            </div>

            <div class="plan-edit__style-008">
                <div>
                    <label class="plan-edit__style-005">Año inicio</label>
                    <input type="number" name="anio_inicio" value="{{ old('anio_inicio', $plan->anio_inicio) }}" min="2000"
                         class="plan-edit__style-006">
                </div>
                <div>
                    <label class="plan-edit__style-005">Año fin</label>
                    <input type="number" name="anio_fin" value="{{ old('anio_fin', $plan->anio_fin) }}" min="2000"
                         class="plan-edit__style-006">
                </div>
            </div>

            <div>
                <label class="plan-edit__style-005">
                    ODS de la agenda activa a los que contribuye este plan (opcional)
                </label>
                <p class="plan-edit__style-017">
                    Puedes agregar ODS vigentes de la agenda activa. Las selecciones anteriores de este plan se conservan para mantener su historial.
                </p>
                @if($misOds->isEmpty())
                    <p class="plan-edit__style-009">
                        No hay ODS vigentes para agregar.
                        <a href="{{ route('planificacion.ods.create') }}" class="plan-edit__style-010">Registrar uno</a>
                    </p>
                @else
                    <div class="plan-edit__style-011">
                        @foreach($misOds as $od)
                            <label class="plan-edit__style-012">
                                <input
                                    type="checkbox"
                                    name="ods_seleccionados[]"
                                    value="{{ $od->id }}"
                                    {{ in_array($od->id, old('ods_seleccionados', $odsSeleccionados)) ? 'checked' : '' }}
                                >
                                <span>
                                    ODS {{ $od->numero }}: {{ $od->nombre }}
                                    @if ($od->trashed() || ! $od->estado || ! $od->catalogoOds?->estado || ! $od->catalogoOds?->agenda?->estado)
                                        <small class="plan-edit__style-018">Vigencia histórica del plan</small>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('ods_seleccionados')<p class="plan-edit__style-007">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="plan-edit__style-014">
            <button type="submit"
                 class="plan-edit__style-015">
                Guardar cambios
            </button>
            <a href="{{ route('planificacion.plan.index') }}"
                class="plan-edit__style-016">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
