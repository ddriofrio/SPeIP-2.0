@extends('layouts.app-simple')
@section('title', 'Nuevo Plan Institucional')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/plan.css') }}?v={{ filemtime(public_path('css/modules/plan.css')) }}">
@endpush

@section('content')
<div class="mb-4">
    <a href="{{ route('planificacion.plan.index') }}" class="plan-create__style-001">← Volver</a>
    <h2 class="plan-create__style-002">Nuevo Plan Institucional</h2>
</div>

<div class="plan-create__style-003">
    <form method="POST" action="{{ route('planificacion.plan.store') }}">
        @csrf
        <div class="plan-create__style-004">

            <div>
                <label class="plan-create__style-005">Nombre del plan</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}"
                     class="plan-create__style-006">
                @error('nombre')<p class="plan-create__style-007">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="plan-create__style-005">Descripción</label>
                <textarea name="descripcion" rows="3"
                     class="plan-create__style-006">{{ old('descripcion') }}</textarea>
            </div>

            <div>
                <label class="plan-create__style-005">Misión</label>
                <textarea name="mision" rows="3"
                     class="plan-create__style-006">{{ old('mision') }}</textarea>
            </div>

            <div>
                <label class="plan-create__style-005">Visión</label>
                <textarea name="vision" rows="3"
                     class="plan-create__style-006">{{ old('vision') }}</textarea>
            </div>

            <div class="plan-create__style-008">
                <div>
                    <label class="plan-create__style-005">Año inicio</label>
                    <input type="number" name="anio_inicio" value="{{ old('anio_inicio', date('Y')) }}" min="2000"
                         class="plan-create__style-006">
                    @error('anio_inicio')<p class="plan-create__style-007">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="plan-create__style-005">Año fin</label>
                    <input type="number" name="anio_fin" value="{{ old('anio_fin', date('Y') + 4) }}" min="2000"
                         class="plan-create__style-006">
                    @error('anio_fin')<p class="plan-create__style-007">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="plan-create__style-005">
                    ODS de la agenda activa a los que contribuye este plan (opcional)
                </label>
                @if($misOds->isEmpty())
                    <p class="plan-create__style-009">
                        No tienes ODS vigentes de la agenda activa para asociar.
                        <a href="{{ route('planificacion.ods.create') }}" class="plan-create__style-010">Registrar uno</a>
                    </p>
                @else
                    <div class="plan-create__style-011">
                        @foreach($misOds as $od)
                            <label class="plan-create__style-012">
                                <input
                                    type="checkbox"
                                    name="ods_seleccionados[]"
                                    value="{{ $od->id }}"
                                    {{ in_array($od->id, old('ods_seleccionados', [])) ? 'checked' : '' }}
                                >
                                <span>ODS {{ $od->numero }}: {{ $od->nombre }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('ods_seleccionados')<p class="plan-create__style-007">{{ $message }}</p>@enderror
            </div>

        </div>

        <div class="plan-create__style-014">
            <button type="submit"
                 class="plan-create__style-015">
                Guardar plan
            </button>
            <a href="{{ route('planificacion.plan.index') }}"
                class="plan-create__style-016">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
