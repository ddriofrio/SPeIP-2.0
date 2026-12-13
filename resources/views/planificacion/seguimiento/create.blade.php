@extends('layouts.app-simple')
@section('title', 'Registrar seguimiento')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/modules/seguimiento.css') }}?v={{ filemtime(public_path('css/modules/seguimiento.css')) }}">
@endpush

@section('content')
@php($editando = $seguimiento !== null)
<div class="seguimiento-create__style-001">
    <div class="seguimiento-create__style-002">
        <a href="{{ route('planificacion.seguimiento.index') }}" class="seguimiento-create__style-003">← Volver a seguimientos</a>
        <h2 class="seguimiento-create__style-004">{{ $editando ? 'Editar seguimiento' : 'Registrar seguimiento' }}</h2>
        <p class="seguimiento-create__style-005">Registra el avance y adjunta imágenes como evidencia. El seguimiento quedará asociado a tu usuario revisor.</p>
    </div>

    @if($proyectos->isEmpty())
        <div class="seguimiento-create__style-006">
            Primero necesitas un proyecto activo para registrar avances.
            <a href="{{ route('planificacion.proyecto.index') }}" class="seguimiento-create__style-007">Ver proyectos</a>
        </div>
    @else
        <div class="seguimiento-create__style-008">
            @if($proyecto)
                <div class="seguimiento-create__style-009">
                    <p class="seguimiento-create__style-010">Proyecto seleccionado</p>
                    <p class="seguimiento-create__style-011">{{ $proyecto->nombre }}</p>
                    @if($meta)<p class="seguimiento-create__style-012">Meta: {{ $meta->nombre_meta }}</p>@endif
                    @if($indicador)<p class="seguimiento-create__style-012">Indicador: {{ $indicador->nombre_indicador }}</p>@endif
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data" action="{{ $editando ? route('planificacion.seguimiento.update', $seguimiento) : route('planificacion.seguimiento.store') }}">
                @csrf
                @if($editando) @method('PUT') @endif

                <div class="seguimiento-create__style-002">
                    <label for="tipo_modulo" class="seguimiento-create__style-013">¿Qué vas a reportar?</label>
                    <select id="tipo_modulo" name="tipo_modulo" required class="seguimiento-create__style-014">
                        <option value="">Selecciona el nivel del seguimiento</option>
                        <option value="proyecto" @selected(old('tipo_modulo', $tipoModulo?->value) === 'proyecto')>Proyecto</option>
                        <option value="meta" @selected(old('tipo_modulo', $tipoModulo?->value) === 'meta')>Meta</option>
                        <option value="indicador" @selected(old('tipo_modulo', $tipoModulo?->value) === 'indicador')>Indicador</option>
                    </select>
                    @error('tipo_modulo') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div class="seguimiento-create__style-002">
                    <label for="proyecto_id" class="seguimiento-create__style-013">Proyecto</label>
                    <select id="proyecto_id" name="proyecto_id" required class="seguimiento-create__style-014">
                        <option value="">Selecciona un proyecto</option>
                        @foreach($proyectos as $opcionProyecto)
                        <option value="{{ $opcionProyecto->id }}" @selected((string) old('proyecto_id', $seguimiento?->proyecto_id ?? $proyecto?->id) === (string) $opcionProyecto->id)>{{ $opcionProyecto->nombre }}</option>
                        @endforeach
                    </select>
                    @error('proyecto_id') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div id="meta-field" class="seguimiento-create__style-002">
                    <label for="meta_id" class="seguimiento-create__style-013">Meta</label>
                    <select id="meta_id" name="meta_id" class="seguimiento-create__style-014">
                        <option value="">Selecciona una meta</option>
                        @foreach($proyectos as $opcionProyecto)
                            @foreach($opcionProyecto->metas as $opcionMeta)
                                <option value="{{ $opcionMeta->id }}" data-proyecto="{{ $opcionProyecto->id }}" @selected((string) old('meta_id', $seguimiento?->meta_id ?? $meta?->id) === (string) $opcionMeta->id)>
                                    {{ $opcionProyecto->nombre }} · {{ $opcionMeta->nombre_meta }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('meta_id') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div id="indicador-field" class="seguimiento-create__style-002">
                    <label for="indicador_id" class="seguimiento-create__style-013">Indicador</label>
                    <select id="indicador_id" name="indicador_id" class="seguimiento-create__style-014">
                        <option value="">Selecciona un indicador</option>
                        @foreach($proyectos as $opcionProyecto)
                            @foreach($opcionProyecto->metas as $opcionMeta)
                                @if($opcionMeta->indicador)
                                    <option value="{{ $opcionMeta->indicador->id }}" data-proyecto="{{ $opcionProyecto->id }}" data-meta="{{ $opcionMeta->id }}" @selected((string) old('indicador_id', $seguimiento?->indicador_id ?? $indicador?->id) === (string) $opcionMeta->indicador->id)>
                                        {{ $opcionProyecto->nombre }} · {{ $opcionMeta->nombre_meta }} · {{ $opcionMeta->indicador->nombre_indicador }}
                                    </option>
                                @endif
                            @endforeach
                        @endforeach
                    </select>
                    @error('indicador_id') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div class="seguimiento-create__style-002">
                    <label for="avance_fisico" class="seguimiento-create__style-013">Avance físico (%)</label>
                    <input id="avance_fisico" name="avance_fisico" type="number" min="0" max="100" step="0.01" required
                        value="{{ old('avance_fisico', $seguimiento?->avance_fisico) }}"
                         class="seguimiento-create__style-014">
                    @error('avance_fisico') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                    <p class="seguimiento-create__style-016">Ingresa un valor entre 0 y 100.</p>
                </div>

                <div class="seguimiento-create__style-002">
                    <label for="estado_informe" class="seguimiento-create__style-013">Estado de revisión</label>
                    <select id="estado_informe" name="estado_informe" required class="seguimiento-create__style-014">
                        @foreach(\App\Enums\EstadoSeguimiento::cases() as $estado)
                            <option value="{{ $estado->value }}" @selected(old('estado_informe', $seguimiento?->estado_informe->value ?? 'sin_revisar') === $estado->value)>{{ $estado->etiqueta() }}</option>
                        @endforeach
                    </select>
                    @error('estado_informe') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div class="seguimiento-create__style-002">
                    <label for="fecha_seguimiento" class="seguimiento-create__style-013">Fecha del seguimiento</label>
                    <input id="fecha_seguimiento" name="fecha_seguimiento" type="date" required max="{{ now()->toDateString() }}"
                        value="{{ old('fecha_seguimiento', $seguimiento?->fecha_seguimiento?->toDateString() ?? now()->toDateString()) }}"
                         class="seguimiento-create__style-014">
                    @error('fecha_seguimiento') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div class="seguimiento-create__style-017">
                    <label for="observaciones" class="seguimiento-create__style-013">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" rows="4" maxlength="5000" class="seguimiento-create__style-018">{{ old('observaciones', $seguimiento?->observaciones) }}</textarea>
                    @error('observaciones') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                @if($seguimiento?->imagenes)
                    <div class="seguimiento-create__style-002">
                        <p class="seguimiento-create__style-019">Evidencias existentes</p>
                        <div class="seguimiento-create__style-020">
                            @foreach($seguimiento->imagenes as $indice => $imagen)
                                <a href="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" target="_blank" rel="noopener">
                                    <img src="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" alt="Evidencia del seguimiento" class="seguimiento-create__style-021">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="seguimiento-create__style-017">
                    <label for="imagenes" class="seguimiento-create__style-013">Imágenes de evidencia</label>
                    <input id="imagenes" name="imagenes[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="seguimiento-create__style-022">
                    <p class="seguimiento-create__style-016">Puedes adjuntar hasta 5 imágenes por envío (JPG, PNG o WEBP; máximo 5 MB cada una). Las nuevas se añadirán a las existentes.</p>
                    @error('imagenes') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                    @error('imagenes.*') <p class="seguimiento-create__style-015">{{ $message }}</p> @enderror
                </div>

                <div class="seguimiento-create__style-023">
                    <button type="submit" class="seguimiento-create__style-024">{{ $editando ? 'Guardar cambios' : 'Registrar seguimiento' }}</button>
                    <a href="{{ route('planificacion.seguimiento.index') }}" class="seguimiento-create__style-025">Cancelar</a>
                </div>
            </form>
        </div>
    @endif
</div>

<script>
    (() => {
        const module = document.getElementById('tipo_modulo');
        const project = document.getElementById('proyecto_id');
        const meta = document.getElementById('meta_id');
        const indicator = document.getElementById('indicador_id');
        const metaField = document.getElementById('meta-field');
        const indicatorField = document.getElementById('indicador-field');

        if (!module || !project || !meta || !indicator) return;

        const filterOptions = (select, attribute, selectedValue) => {
            Array.from(select.options).forEach((option) => {
                if (!option.value) return;
                const visible = option.dataset[attribute] === selectedValue;
                option.hidden = !visible;
                option.disabled = !visible;
            });
            if (select.selectedOptions[0]?.disabled) select.value = '';
        };

        const updateTargetOptions = () => {
            filterOptions(meta, 'proyecto', project.value);
            filterOptions(indicator, 'meta', meta.value);
        };

        const updateFields = () => {
            const needsMeta = ['meta', 'indicador'].includes(module.value);
            const needsIndicator = module.value === 'indicador';
            metaField.hidden = !needsMeta;
            indicatorField.hidden = !needsIndicator;
            meta.required = needsMeta;
            indicator.required = needsIndicator;
            updateTargetOptions();
        };

        project.addEventListener('change', updateFields);
        meta.addEventListener('change', updateFields);
        module.addEventListener('change', updateFields);
        updateFields();
    })();
</script>
@endsection
