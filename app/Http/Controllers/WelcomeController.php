<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\ResumenDashboardService;
use Illuminate\Contracts\View\View;

class WelcomeController extends Controller
{
    public function __invoke(ResumenDashboardService $resumenDashboard): View
    {
        return view('welcome', [
            'estadisticas' => $resumenDashboard->publico(),
        ]);
    }
}
