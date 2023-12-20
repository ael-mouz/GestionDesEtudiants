<?php

namespace App\Http\Controllers;

use App\Services\ResultatService;

class DashboardController extends Controller
{
    public function __invoke(ResultatService $resultats)
    {
        $stats = $resultats->dashboard();

        return view('dashboard', compact('stats'));
    }
}
