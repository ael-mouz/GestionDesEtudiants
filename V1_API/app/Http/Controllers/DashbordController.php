<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Services\ResultatService;

class DashbordController extends Controller
{
    public function __construct(private ResultatService $resultats)
    {
    }

    /**
     * PV of a filiere (by code): notes, weighted average, rank and decision of every student.
     *
     * `notes` is keyed by module code (for example `{"M101": 14.5, "M102": null}`).
     *
     * @response array{
     *   filiere: array{id: int, codefiliere: string, libelle: string, effectif: int},
     *   modules: array<int, array{id: int, codemodule: string, libellemodule: string, coef: int}>,
     *   etudiants: array<int, array{
     *     etudiant: array{id: int, cne: string, nom: string, prenom: string, email: string},
     *     notes: array<string, float|null>,
     *     moyenne: float|null,
     *     decision: 'Admis'|'Non admis'|null,
     *     rang: int|null
     *   }>,
     *   resume: array{inscrits: int, notes: int, moyenne: float|null, max: float|null, min: float|null, admis: int}
     * }
     */
    public function PV(string $filiere)
    {
        $filiere = Filiere::where('codefiliere', $filiere)->firstOrFail();

        return response()->json($this->resultats->pv($filiere), 200);
    }

    /**
     * General average of every filiere.
     *
     * @response array{Filieres: array<int, array{id: int, codefiliere: string, libelle: string, effectif: int, inscrits: int, moyenne: float|null}>}
     */
    public function moyenneGenerale()
    {
        return response()->json(['Filieres' => $this->resultats->moyennesParFiliere()], 200);
    }

    /**
     * Totals, general average and pass rate.
     *
     * @response array{
     *   totaux: array{etudiants: int, filieres: int, inscriptions: int, modules: int, efms: int},
     *   moyenne_generale: float|null,
     *   taux_reussite: float|null,
     *   filieres: array<int, array{id: int, codefiliere: string, libelle: string, effectif: int, inscrits: int, moyenne: float|null}>
     * }
     */
    public function dashboard()
    {
        return response()->json($this->resultats->dashboard(), 200);
    }
}
