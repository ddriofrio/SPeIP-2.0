<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\ResumenDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ResumenDashboardService $resumenDashboard): View
    {
        return view('dashboard', [
            'resumen' => $resumenDashboard->para($request->user()),
        ]);
    }
}
