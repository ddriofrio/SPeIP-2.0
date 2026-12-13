<?php

namespace App\Http\Controllers;

use App\Services\Welcome\EstadisticasPublicasService;
use Illuminate\Contracts\View\View;

class WelcomeController extends Controller
{
    public function __invoke(EstadisticasPublicasService $estadisticasPublicas): View
    {
        return view('welcome', [
            'estadisticas' => $estadisticasPublicas->paraPortada(),
        ]);
    }
}
