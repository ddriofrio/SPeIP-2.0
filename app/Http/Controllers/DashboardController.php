<?php

namespace App\Http\Controllers;

use App\Models\Entidad;
use App\Services\Dashboard\ResumenDashboardService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ResumenDashboardService $resumenDashboard): View
    {
        $filtros = $request->user()->esSuperAdmin()
            ? $request->validate([
                'entidad_id' => ['nullable', 'integer', 'exists:entidades,id'],
                'tipo_entidad' => ['nullable', Rule::in(Entidad::query()->distinct()->pluck('tipo_entidad')->all())],
                'modulo' => ['nullable', Rule::in(['plan', 'opnd', 'oei', 'proyecto', 'meta', 'indicador', 'seguimiento', 'autenticacion', 'superadmin', 'admin', 'sistema'])],
            ])
            : [];

        return view('dashboard', [
            'resumen' => $resumenDashboard->para($request->user(), $filtros),
        ]);
    }
}
