<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\AgendaOdsRequest;
use App\Http\Requests\Planificacion\OdsCatalogoRequest;
use App\Http\Requests\Planificacion\OdsMetaCatalogoRequest;
use App\Models\Catalogo\AgendaOds;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Catalogo\OdsMetaCatalogo;
use App\Services\Planificacion\CatalogoOdsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoOdsController extends Controller
{
    public function __construct(private readonly CatalogoOdsService $catalogo) {}

    public function consulta(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $anio = filter_var($request->input('anio'), FILTER_VALIDATE_INT);

        $agendas = AgendaOds::query()
            ->where('estado', true)
            ->when($buscar !== '', fn ($query) => $query->where(function ($filtro) use ($buscar) {
                $filtro->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('anio_inicio', 'like', "%{$buscar}%")
                    ->orWhere('anio_fin', 'like', "%{$buscar}%");
            }))
            ->when($anio !== false, fn ($query) => $query
                ->where('anio_inicio', '<=', $anio)
                ->where('anio_fin', '>=', $anio))
            ->with(['objetivos' => fn ($query) => $query
                ->where('estado', true)
                ->orderBy('numero')
                ->with(['metas' => fn ($metas) => $metas
                    ->where('estado', true)
                    ->orderBy('codigo')]),
            ])
            ->orderByDesc('anio_inicio')
            ->paginate(5)
            ->withQueryString();

        return view('planificacion.catalogo-ods.index', compact('agendas', 'buscar', 'anio'));
    }

    public function index(Request $request): View
    {
        $campo = $request->input('campo', '');
        $valor = trim((string) $request->input('valor', ''));
        $camposPermitidos = ['nombre', 'periodo', 'estado'];
        $campo = in_array($campo, $camposPermitidos, true) ? $campo : '';
        $anio = $campo === 'periodo' ? filter_var($valor, FILTER_VALIDATE_INT) : false;

        $agendas = AgendaOds::query()
            ->withCount([
                'objetivos',
                'objetivos as objetivos_activos_count' => fn ($query) => $query->where('estado', true),
            ])
            ->when($campo === 'nombre' && $valor !== '', fn ($query) => $query->where('nombre', 'like', "%{$valor}%"))
            ->when($campo === 'periodo' && $anio !== false, fn ($query) => $query
                ->where('anio_inicio', '<=', $anio)
                ->where('anio_fin', '>=', $anio))
            ->when($campo === 'estado' && in_array($valor, ['activa', 'inactiva'], true), fn ($query) => $query->where('estado', $valor === 'activa'))
            ->orderByDesc('anio_inicio')
            ->paginate(10)
            ->withQueryString();

        return view('superadmin.catalogo-ods.agendas.index', compact('agendas', 'campo', 'valor'));
    }

    public function createAgenda(): View
    {
        return view('superadmin.catalogo-ods.agendas.create');
    }

    public function showAgenda(AgendaOds $agenda): View
    {
        $agenda->load(['objetivos' => fn ($query) => $query
            ->with(['metas' => fn ($metas) => $metas->orderBy('codigo')])
            ->orderBy('numero')]);

        return view('superadmin.catalogo-ods.agendas.show', compact('agenda'));
    }

    public function editAgenda(AgendaOds $agenda): View
    {
        $agenda->loadCount('objetivos');

        return view('superadmin.catalogo-ods.agendas.edit', compact('agenda'));
    }

    public function objetivos(AgendaOds $agenda): View
    {
        $agenda->load(['objetivos' => fn ($query) => $query
            ->withCount([
                'metas',
                'registrosInstitucionales as registros_usados' => fn ($registros) => $registros->withTrashed(),
            ])
            ->orderBy('numero')]);

        return view('superadmin.catalogo-ods.objetivos.index', compact('agenda'));
    }

    public function storeAgenda(AgendaOdsRequest $request): RedirectResponse
    {
        $agenda = $this->catalogo->crearAgenda($request->validated());

        return redirect()->route('superadmin.catalogo-ods.agendas.edit', $agenda)
            ->with('success', 'Agenda registrada. Ahora puedes agregar los objetivos ODS que la conforman.');
    }

    public function updateAgenda(AgendaOdsRequest $request, AgendaOds $agenda): RedirectResponse
    {
        $this->catalogo->actualizarAgenda($agenda, $request->validated());

        return redirect()->route('superadmin.catalogo-ods.agendas.edit', $agenda)
            ->with('success', 'Agenda actualizada correctamente.');
    }

    public function inhabilitarAgendaForm(AgendaOds $agenda): View
    {
        return view('superadmin.catalogo-ods.agendas.inhabilitar', compact('agenda'));
    }

    public function inhabilitarAgenda(AgendaOds $agenda): RedirectResponse
    {
        $this->catalogo->inhabilitarAgenda($agenda);

        return redirect()->route('superadmin.catalogo-ods.agendas.index')
            ->with('success', 'Agenda inhabilitada. Sus objetivos y relaciones históricas se conservaron.');
    }

    public function activarAgenda(AgendaOds $agenda): RedirectResponse
    {
        $this->catalogo->activarAgenda($agenda);

        return redirect()->route('superadmin.catalogo-ods.agendas.index')
            ->with('success', "{$agenda->nombre} activada. Las demás agendas quedaron inactivas.");
    }

    public function storeObjetivo(OdsCatalogoRequest $request, AgendaOds $agenda): RedirectResponse
    {
        $this->catalogo->crearObjetivo($agenda, $request->validated());

        return redirect()->route('superadmin.catalogo-ods.agendas.objetivos', $agenda)
            ->with('success', 'ODS registrado en el catálogo.');
    }

    public function updateObjetivo(OdsCatalogoRequest $request, AgendaOds $agenda, OdsCatalogo $objetivo): RedirectResponse
    {
        abort_unless($objetivo->agenda_id === $agenda->id, 404);
        $this->catalogo->actualizarObjetivo($objetivo, $request->validated());

        return redirect()->route('superadmin.catalogo-ods.agendas.objetivos', $agenda)
            ->with('success', 'ODS actualizado correctamente.');
    }

    public function inhabilitarObjetivo(AgendaOds $agenda, OdsCatalogo $objetivo): RedirectResponse
    {
        abort_unless($objetivo->agenda_id === $agenda->id, 404);
        $this->catalogo->inhabilitarObjetivo($objetivo);

        return redirect()->route('superadmin.catalogo-ods.agendas.objetivos', $agenda)
            ->with('success', 'ODS inhabilitado. Los registros institucionales existentes se conservaron.');
    }

    public function metas(Request $request, AgendaOds $agenda, OdsCatalogo $objetivo): View
    {
        abort_unless($objetivo->agenda_id === $agenda->id, 404);
        $objetivo->load('agenda');
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado', '');
        $porPagina = (int) $request->input('por_pagina', 15);
        $porPagina = in_array($porPagina, [10, 20, 50], true) ? $porPagina : 15;

        $metas = $objetivo->metas()
            ->withCount('seleccionesInstitucionales')
            ->when($buscar !== '', fn ($query) => $query->where(function ($filtro) use ($buscar) {
                $filtro->where('codigo', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            }))
            ->when(in_array($estado, ['0', '1'], true), fn ($query) => $query->where('estado', (bool) $estado))
            ->orderBy('codigo')
            ->paginate($porPagina)
            ->withQueryString();

        return view('superadmin.catalogo-ods.metas.index', compact('agenda', 'objetivo', 'metas', 'buscar', 'estado', 'porPagina'));
    }

    public function storeMeta(OdsMetaCatalogoRequest $request, AgendaOds $agenda, OdsCatalogo $objetivo): RedirectResponse
    {
        abort_unless($objetivo->agenda_id === $agenda->id, 404);
        $this->catalogo->crearMeta($objetivo, $request->validated());

        return redirect()->route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo])
            ->with('success', 'Meta registrada en el catálogo.');
    }

    public function updateMeta(OdsMetaCatalogoRequest $request, AgendaOds $agenda, OdsCatalogo $objetivo, OdsMetaCatalogo $meta): RedirectResponse
    {
        abort_unless($objetivo->agenda_id === $agenda->id && $meta->ods_catalogo_id === $objetivo->id, 404);

        $this->catalogo->actualizarMeta($meta, $request->validated());

        return redirect()->route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo])
            ->with('success', 'Meta actualizada correctamente.');
    }

    public function inhabilitarMeta(AgendaOds $agenda, OdsCatalogo $objetivo, OdsMetaCatalogo $meta): RedirectResponse
    {
        abort_unless($objetivo->agenda_id === $agenda->id && $meta->ods_catalogo_id === $objetivo->id, 404);

        $this->catalogo->inhabilitarMeta($meta);

        return redirect()->route('superadmin.catalogo-ods.objetivos.metas', [$agenda, $objetivo])
            ->with('success', 'Meta inhabilitada. Las selecciones institucionales existentes se conservaron.');
    }
}
