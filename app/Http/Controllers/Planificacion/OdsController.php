<?php

namespace App\Http\Controllers\Planificacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\OdsRequest;
use App\Models\Catalogo\OdsCatalogo;
use App\Models\Entidad;
use App\Models\Ods;
use App\Models\User;
use App\Services\Planificacion\OdsService;
use App\Services\Planificacion\PlanificacionVisibilityService;
use App\Support\Filters\OdsFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OdsController extends Controller
{
    public function __construct(
        private readonly OdsService $odsService,
        private readonly PlanificacionVisibilityService $visibilidad,
    ) {}

    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $consulta = Ods::withCount('metasSeleccionadas');

        if ($user->esSuperAdmin()) {
            $consulta->with([
                'user' => fn ($query) => $query->withTrashed()->with([
                    'entidad' => fn ($entidad) => $entidad->withTrashed(),
                ]),
            ]);
        }

        $query = $this->visibilidad->filtrar($consulta, $user, $request, 'user');

        OdsFilter::aplicar($query, $request);

        $ods = $query->orderBy('numero')->paginate(10)->withQueryString();
        $entidades = $user->esSuperAdmin() ? Entidad::orderBy('razon_social')->get() : collect();

        return view('planificacion.ods.index', compact('ods', 'entidades'));
    }

    public function create()
    {
        $catalogo = $this->catalogoDisponible();
        $catalogoDatos = $this->datosParaFormulario($catalogo);

        return view('planificacion.ods.create', compact('catalogo', 'catalogoDatos'));
    }

    public function store(OdsRequest $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $od = $this->odsService->crear($user, $request->validated());

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', "ODS {$od->numero}: {$od->nombre} registrado correctamente.");
    }

    public function show(Ods $od)
    {
        $this->authorize('view', $od);
        $od->load([
            'catalogoOds.agenda',
            'metasSeleccionadas',
            'user' => fn ($query) => $query->withTrashed()->with([
                'entidad' => fn ($entidad) => $entidad->withTrashed(),
            ]),
        ]);

        return view('planificacion.ods.show', compact('od'));
    }

    public function edit(Ods $od)
    {
        $this->authorize('update', $od);
        $catalogo = $this->catalogoDisponible($od);
        $catalogoDatos = $this->datosParaFormulario($catalogo);
        $metasSeleccionadas = $od->metasSeleccionadas()
            ->pluck('ods_metas_catalogo.id')
            ->map(fn ($id) => (string) $id)
            ->all();

        return view('planificacion.ods.edit', compact('od', 'catalogo', 'catalogoDatos', 'metasSeleccionadas'));
    }

    public function update(OdsRequest $request, Ods $od)
    {
        $this->odsService->actualizar($od, $request->validated());

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS actualizado correctamente.');
    }

    public function destroy(Ods $od)
    {
        $this->authorize('delete', $od);
        $od->delete();

        return redirect()
            ->route('planificacion.ods.index')
            ->with('success', 'ODS eliminado correctamente.');
    }

    private function catalogoDisponible(?Ods $actual = null)
    {
        return OdsCatalogo::query()
            ->where(function ($query) use ($actual) {
                $query->where(function ($activo) {
                    $activo->where('estado', true)
                        ->whereHas('agenda', fn ($agenda) => $agenda->where('estado', true));
                });

                if ($actual?->ods_catalogo_id) {
                    $query->orWhere('id', $actual->ods_catalogo_id);
                }
            })
            ->with([
                'agenda:id,nombre',
                'metas' => fn ($query) => $query
                    ->where(function ($metas) use ($actual) {
                        $metas->where('estado', true);

                        if ($actual) {
                            $seleccionadas = $actual->metasSeleccionadas()
                                ->pluck('ods_metas_catalogo.id');

                            if ($seleccionadas->isNotEmpty()) {
                                $metas->orWhereIn('id', $seleccionadas);
                            }
                        }
                    })
                    ->orderBy('codigo'),
            ])
            ->orderBy('agenda_id')
            ->orderBy('numero')
            ->get();
    }

    private function datosParaFormulario($catalogo): array
    {
        return $catalogo->mapWithKeys(fn (OdsCatalogo $objetivo) => [
            $objetivo->id => [
                'nombre' => $objetivo->nombre,
                'numero' => $objetivo->numero,
                'agenda' => $objetivo->agenda?->nombre,
                'metas' => $objetivo->metas->mapWithKeys(fn ($meta) => [
                    $meta->id => ['codigo' => $meta->codigo, 'descripcion' => $meta->descripcion],
                ]),
            ],
        ])->all();
    }
}
