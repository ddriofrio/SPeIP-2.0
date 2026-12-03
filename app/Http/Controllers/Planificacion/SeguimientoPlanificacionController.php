<?php

namespace App\Http\Controllers\Planificacion;

use App\Enums\TipoModuloSeguimiento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Planificacion\SeguimientoPlanificacionRequest;
use App\Models\Indicador;
use App\Models\Meta;
use App\Models\Proyecto;
use App\Models\SeguimientoPlanificacion;
use App\Models\User;
use App\Services\Planificacion\SeguimientoPlanificacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeguimientoPlanificacionController extends Controller
{
    public function __construct(private readonly SeguimientoPlanificacionService $seguimientos) {}

    public function index()
    {
        /** @var User $usuario */
        $usuario = Auth::user();

        $seguimientos = SeguimientoPlanificacion::query()
            ->with(['proyecto', 'meta', 'indicador'])
            ->where('user_id', $usuario->id)
            ->orderByDesc('fecha_seguimiento')
            ->orderByDesc('id')
            ->paginate(15);

        return view('planificacion.seguimiento.index', compact('seguimientos'));
    }

    public function create(Request $request)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $tipoModulo = TipoModuloSeguimiento::tryFrom((string) $request->query('tipo_modulo'));

        abort_if($tipoModulo === null, 404);

        $proyecto = Proyecto::query()
            ->where('user_id', $usuario->id)
            ->with('oei.opnd.plan')
            ->findOrFail($request->integer('proyecto_id'));

        $meta = null;
        $indicador = null;

        if (in_array($tipoModulo, [TipoModuloSeguimiento::Meta, TipoModuloSeguimiento::Indicador], true)) {
            $meta = Meta::query()
                ->where('proyecto_id', $proyecto->id)
                ->findOrFail($request->integer('meta_id'));
        }

        if ($tipoModulo === TipoModuloSeguimiento::Indicador) {
            $indicador = Indicador::query()
                ->where('meta_id', $meta->id)
                ->findOrFail($request->integer('indicador_id'));
        }

        return view('planificacion.seguimiento.create', compact('tipoModulo', 'proyecto', 'meta', 'indicador'));
    }

    public function store(SeguimientoPlanificacionRequest $request)
    {
        /** @var User $usuario */
        $usuario = Auth::user();
        $seguimiento = $this->seguimientos->registrar($usuario, $request->validated());

        return redirect()
            ->route('planificacion.seguimiento.show', $seguimiento)
            ->with('success', 'Avance registrado correctamente. Quedó pendiente de revisión.');
    }

    public function show(SeguimientoPlanificacion $seguimiento)
    {
        $this->authorize('view', $seguimiento);
        $seguimiento->load(['proyecto', 'meta', 'indicador', 'usuario']);

        return view('planificacion.seguimiento.show', compact('seguimiento'));
    }
}
