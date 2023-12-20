<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Services\ResultatService;

class DashbordController extends Controller
{
    public function __construct(private ResultatService $resultats)
    {
    }

    /** PV of a filiere (by code): notes, weighted average, rank and decision of every student. */
    public function PV(string $filiere)
    {
        $filiere = Filiere::where('codefiliere', $filiere)->firstOrFail();

        return response()->json($this->resultats->pv($filiere), 200);
    }

    /** General average of every filiere. */
    public function moyenneGenerale()
    {
        return response()->json(['Filieres' => $this->resultats->moyennesParFiliere()], 200);
    }

    /** Totals, general average and pass rate. */
    public function dashboard()
    {
        return response()->json($this->resultats->dashboard(), 200);
    }
}
