@extends('layouts.app-simple')
@section('title', 'Registrar seguimiento')

@section('content')
@php($editando = $seguimiento !== null)
<div style="max-width:760px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('planificacion.seguimiento.index') }}" style="font-size:0.85rem;color:#718096;text-decoration:none;">← Volver a seguimientos</a>
        <h2 style="font-size:1.2rem;font-weight:700;color:#1A3A5C;margin-top:0.35rem;">{{ $editando ? 'Editar seguimiento' : 'Registrar seguimiento' }}</h2>
        <p style="font-size:0.85rem;color:#64748B;margin-top:0.25rem;">Registra el avance y adjunta imágenes como evidencia. El seguimiento quedará asociado a tu usuario revisor.</p>
    </div>

    @if($proyectos->isEmpty())
        <div style="background:white;border-radius:12px;padding:1.5rem;color:#64748B;">
            Primero necesitas un proyecto activo para registrar avances.
            <a href="{{ route('planificacion.proyecto.index') }}" style="color:#1A3A5C;font-weight:700;">Ver proyectos</a>
        </div>
    @else
        <div style="background:white;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,0.07);padding:1.5rem;">
            @if($proyecto)
                <div style="padding:1rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;margin-bottom:1.25rem;">
                    <p style="font-size:0.7rem;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.06em;">Proyecto seleccionado</p>
                    <p style="font-size:0.95rem;font-weight:700;color:#1A3A5C;margin-top:0.25rem;">{{ $proyecto->nombre }}</p>
                    @if($meta)<p style="font-size:0.82rem;color:#475569;margin-top:0.2rem;">Meta: {{ $meta->nombre_meta }}</p>@endif
                    @if($indicador)<p style="font-size:0.82rem;color:#475569;margin-top:0.2rem;">Indicador: {{ $indicador->nombre_indicador }}</p>@endif
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data" action="{{ $editando ? route('planificacion.seguimiento.update', $seguimiento) : route('planificacion.seguimiento.store') }}">
                @csrf
                @if($editando) @method('PUT') @endif

                <div style="margin-bottom:1rem;">
                    <label for="tipo_modulo" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">¿Qué vas a reportar?</label>
                    <select id="tipo_modulo" name="tipo_modulo" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                        <option value="">Selecciona el nivel del seguimiento</option>
                        <option value="proyecto" @selected(old('tipo_modulo', $tipoModulo?->value) === 'proyecto')>Proyecto</option>
                        <option value="meta" @selected(old('tipo_modulo', $tipoModulo?->value) === 'meta')>Meta</option>
                        <option value="indicador" @selected(old('tipo_modulo', $tipoModulo?->value) === 'indicador')>Indicador</option>
                    </select>
                    @error('tipo_modulo') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:1rem;">
                    <label for="proyecto_id" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Proyecto</label>
                    <select id="proyecto_id" name="proyecto_id" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                        <option value="">Selecciona un proyecto</option>
                        @foreach($proyectos as $opcionProyecto)
                        <option value="{{ $opcionProyecto->id }}" @selected((string) old('proyecto_id', $seguimiento?->proyecto_id ?? $proyecto?->id) === (string) $opcionProyecto->id)>{{ $opcionProyecto->nombre }}</option>
                        @endforeach
                    </select>
                    @error('proyecto_id') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div id="meta-field" style="margin-bottom:1rem;">
                    <label for="meta_id" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Meta</label>
                    <select id="meta_id" name="meta_id" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                        <option value="">Selecciona una meta</option>
                        @foreach($proyectos as $opcionProyecto)
                            @foreach($opcionProyecto->metas as $opcionMeta)
                                <option value="{{ $opcionMeta->id }}" data-proyecto="{{ $opcionProyecto->id }}" @selected((string) old('meta_id', $seguimiento?->meta_id ?? $meta?->id) === (string) $opcionMeta->id)>
                                    {{ $opcionProyecto->nombre }} · {{ $opcionMeta->nombre_meta }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('meta_id') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div id="indicador-field" style="margin-bottom:1rem;">
                    <label for="indicador_id" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Indicador</label>
                    <select id="indicador_id" name="indicador_id" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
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
                    @error('indicador_id') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:1rem;">
                    <label for="avance_fisico" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Avance físico (%)</label>
                    <input id="avance_fisico" name="avance_fisico" type="number" min="0" max="100" step="0.01" required
                        value="{{ old('avance_fisico', $seguimiento?->avance_fisico) }}"
                        style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                    @error('avance_fisico') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                    <p style="font-size:0.72rem;color:#64748B;margin-top:0.25rem;">Ingresa un valor entre 0 y 100.</p>
                </div>

                <div style="margin-bottom:1rem;">
                    <label for="estado_informe" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Estado de revisión</label>
                    <select id="estado_informe" name="estado_informe" required style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                        @foreach(\App\Enums\EstadoSeguimiento::cases() as $estado)
                            <option value="{{ $estado->value }}" @selected(old('estado_informe', $seguimiento?->estado_informe->value ?? 'sin_revisar') === $estado->value)>{{ $estado->etiqueta() }}</option>
                        @endforeach
                    </select>
                    @error('estado_informe') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:1rem;">
                    <label for="fecha_seguimiento" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Fecha del seguimiento</label>
                    <input id="fecha_seguimiento" name="fecha_seguimiento" type="date" required max="{{ now()->toDateString() }}"
                        value="{{ old('fecha_seguimiento', $seguimiento?->fecha_seguimiento?->toDateString() ?? now()->toDateString()) }}"
                        style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;">
                    @error('fecha_seguimiento') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:1.25rem;">
                    <label for="observaciones" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" rows="4" maxlength="5000" style="width:100%;border:1.5px solid #CBD5E1;border-radius:8px;padding:0.65rem 0.75rem;font-size:0.9rem;resize:vertical;">{{ old('observaciones', $seguimiento?->observaciones) }}</textarea>
                    @error('observaciones') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                @if($seguimiento?->imagenes)
                    <div style="margin-bottom:1rem;">
                        <p style="font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.5rem;">Evidencias existentes</p>
                        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                            @foreach($seguimiento->imagenes as $indice => $imagen)
                                <a href="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" target="_blank" rel="noopener">
                                    <img src="{{ route('planificacion.seguimiento.imagen', [$seguimiento, $indice]) }}" alt="Evidencia del seguimiento" style="width:100px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #CBD5E1;">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div style="margin-bottom:1.25rem;">
                    <label for="imagenes" style="display:block;font-size:0.75rem;font-weight:700;color:#1A3A5C;margin-bottom:0.35rem;">Imágenes de evidencia</label>
                    <input id="imagenes" name="imagenes[]" type="file" accept="image/jpeg,image/png,image/webp" multiple style="width:100%;font-size:0.85rem;">
                    <p style="font-size:0.72rem;color:#64748B;margin-top:0.25rem;">Puedes adjuntar hasta 5 imágenes por envío (JPG, PNG o WEBP; máximo 5 MB cada una). Las nuevas se añadirán a las existentes.</p>
                    @error('imagenes') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                    @error('imagenes.*') <p style="color:#DC2626;font-size:0.75rem;margin-top:0.25rem;">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex;gap:0.75rem;align-items:center;">
                    <button type="submit" style="background:#1A3A5C;color:white;font-weight:700;font-size:0.85rem;padding:0.65rem 1.25rem;border:none;border-radius:8px;cursor:pointer;">{{ $editando ? 'Guardar cambios' : 'Registrar seguimiento' }}</button>
                    <a href="{{ route('planificacion.seguimiento.index') }}" style="font-size:0.85rem;color:#64748B;text-decoration:none;">Cancelar</a>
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
