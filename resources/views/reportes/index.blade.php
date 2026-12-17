@extends('layouts.app-simple')

@section('title', 'Reportes')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('css/modules/reportes.css') }}?v={{ filemtime(public_path('css/modules/reportes.css')) }}">
@endpush

@section('content')
@php
    $descripcionesModulos = [
        'general' => 'Agrupa la información disponible para tu perfil.',
        'entidad' => 'Consulta las instituciones registradas en el sistema.',
        'usuario' => 'Consulta las cuentas y sus roles asignados.',
        'usuarios' => 'Consulta las cuentas de tu entidad.',
        'plan' => 'Revisa los planes institucionales y sus períodos.',
        'ods' => 'Consulta los objetivos de desarrollo sostenible relacionados.',
        'opnd' => 'Revisa los objetivos del Plan Nacional de Desarrollo.',
        'oei' => 'Consulta los objetivos estratégicos institucionales.',
        'proyecto' => 'Revisa los proyectos y su información de inversión.',
        'meta' => 'Consulta las metas asociadas a los proyectos.',
        'indicador' => 'Revisa los indicadores institucionales registrados.',
    ];
@endphp

<main class="reports-page">
    {{-- Encabezado --}}
    <header class="reports-heading">
        <div>
            <span class="reports-eyebrow">Consulta y exportación</span>
            <h1>Reportes</h1>
            <p>Elige la información que necesitas y descárgala en el formato adecuado.</p>
        </div>
    </header>

    {{-- Alcance de consulta --}}
    <section class="reports-scope" aria-label="Alcance del reporte">
        <span class="reports-scope__icon" aria-hidden="true">i</span>
        <div>
            <span class="reports-scope__label">{{ $tituloAlcance }}</span>
            @if ($entidadNombre)
                <strong class="reports-scope__entity">{{ $entidadNombre }}</strong>
            @elseif (! $mostrarFiltroEntidad)
                <strong class="reports-scope__entity">Registros de tu usuario</strong>
            @else
                <strong class="reports-scope__entity">Puedes consultar todo el sistema o elegir una entidad</strong>
            @endif
        </div>
    </section>

    {{-- Selección del reporte y filtros --}}
    <form class="reports-card" method="GET" action="{{ $descargaUrl }}">
        <input type="hidden" name="modulo" id="report-module-value" value="general">

        <fieldset class="reports-fieldset">
            <legend class="reports-section-title">
                <span class="reports-step">1</span>
                ¿Qué información quieres reportar?
            </legend>
            <p class="reports-section-copy">Selecciona una tarjeta. El reporte se preparará con los datos que corresponden a tu perfil.</p>

            <div class="reports-module-grid" role="group" aria-label="Módulos disponibles para reportar">
                <button
                    class="reports-module is-selected"
                    type="button"
                    data-report-module="general"
                    data-report-label="Reporte general"
                    aria-pressed="true">
                    <span class="reports-module__mark" aria-hidden="true">＋</span>
                    <span class="reports-module__text">
                        <strong>Reporte general</strong>
                        <small>{{ $descripcionesModulos['general'] }}</small>
                    </span>
                    <span class="reports-module__check" aria-hidden="true">✓</span>
                </button>

                @foreach ($modulos as $key => $label)
                    <button
                        class="reports-module"
                        type="button"
                        data-report-module="{{ $key }}"
                        data-report-label="{{ $label }}"
                        aria-pressed="false">
                        <span class="reports-module__mark" aria-hidden="true">{{ strtoupper(substr($label, 0, 1)) }}</span>
                        <span class="reports-module__text">
                            <strong>{{ $label }}</strong>
                            <small>{{ $descripcionesModulos[$key] ?? 'Consulta los registros de este módulo.' }}</small>
                        </span>
                        <span class="reports-module__check" aria-hidden="true">✓</span>
                    </button>
                @endforeach
            </div>
        </fieldset>

        {{-- Filtros disponibles según el rol --}}
        @if ($mostrarFiltroEntidad || $mostrarFiltroRegistro)
            <fieldset class="reports-fieldset reports-filters">
                <legend class="reports-section-title">
                    <span class="reports-step">2</span>
                    Ajusta el alcance
                </legend>

                <div class="reports-filter-grid">
                    @if ($mostrarFiltroEntidad)
                        <label class="reports-field" for="report-entity">
                            <span>Entidad</span>
                            <select class="reports-select" name="entidad_id" id="report-entity">
                                <option value="">Todas las entidades</option>
                                @foreach ($entidades as $entidad)
                                    <option value="{{ $entidad['id'] }}">{{ $entidad['label'] }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif

                    @if ($mostrarFiltroRegistro)
                        <label class="reports-field reports-record-filter" for="report-record">
                            <span>Registro específico <small>(opcional)</small></span>
                            <select class="reports-select" name="registro_id" id="report-record">
                                <option value="">Todos los registros del módulo</option>
                            </select>
                        </label>
                    @endif
                </div>
            </fieldset>
        @endif

        {{-- Confirmación del contenido y formatos de descarga --}}
        <section class="reports-download" aria-labelledby="report-download-title">
            <div class="reports-download__summary" aria-live="polite">
                <span class="reports-download__label">Prepararás</span>
                <strong id="report-download-title">Reporte general</strong>
                <span id="report-scope-summary">
                    @if ($mostrarFiltroEntidad)
                        Todas las entidades
                    @elseif ($entidadNombre)
                        {{ $entidadNombre }}
                    @else
                        Registros de tu usuario
                    @endif
                </span>
            </div>

            <div class="reports-download__actions">
                <button class="reports-download-button reports-download-button--pdf" type="submit" name="formato" value="pdf">
                    <span class="reports-download-button__format" aria-hidden="true">PDF</span>
                    <span><strong>Descargar PDF</strong><small>Documento para consultar o imprimir</small></span>
                </button>
                <button class="reports-download-button reports-download-button--excel" type="submit" name="formato" value="excel">
                    <span class="reports-download-button__format" aria-hidden="true">XLSX</span>
                    <span><strong>Descargar Excel</strong><small>Datos para ordenar y analizar</small></span>
                </button>
            </div>
        </section>
    </form>
</main>

{{-- Opciones de registro en JSON seguro para el selector contextual. --}}
<script type="application/json" id="report-records-data">{!! json_encode($registrosPorModulo, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const recordsData = JSON.parse(document.getElementById('report-records-data').textContent);
        const moduleInput = document.getElementById('report-module-value');
        const reportTitle = document.getElementById('report-download-title');
        const scopeSummary = document.getElementById('report-scope-summary');
        const defaultScopeSummary = scopeSummary.textContent.trim();
        const recordFilter = document.querySelector('.reports-record-filter');
        const recordSelect = document.getElementById('report-record');
        const entitySelect = document.getElementById('report-entity');
        const moduleCards = document.querySelectorAll('[data-report-module]');

        function updateScopeSummary() {
            if (entitySelect) {
                const selectedEntity = entitySelect.options[entitySelect.selectedIndex].text;
                scopeSummary.textContent = selectedEntity;
                return;
            }

            if (recordSelect && recordSelect.value) {
                scopeSummary.textContent = recordSelect.options[recordSelect.selectedIndex].text;
                return;
            }

            scopeSummary.textContent = defaultScopeSummary;
        }

        function selectModule(card) {
            const module = card.dataset.reportModule;
            moduleInput.value = module;
            reportTitle.textContent = card.dataset.reportLabel;

            moduleCards.forEach((item) => {
                const selected = item === card;
                item.classList.toggle('is-selected', selected);
                item.setAttribute('aria-pressed', String(selected));
            });

            if (!recordFilter || !recordSelect) return;

            const isGeneral = module === 'general';
            recordFilter.hidden = isGeneral;
            recordSelect.replaceChildren(new Option('Todos los registros del módulo', ''));

            if (!isGeneral) {
                (recordsData[module] || []).forEach((record) => {
                    recordSelect.add(new Option(record.label, record.id));
                });
            }

            updateScopeSummary();
        }

        moduleCards.forEach((card) => {
            card.addEventListener('click', () => selectModule(card));
        });

        selectModule(document.querySelector('[data-report-module].is-selected'));
        entitySelect?.addEventListener('change', updateScopeSummary);
        recordSelect?.addEventListener('change', updateScopeSummary);
    });
</script>
@endsection
