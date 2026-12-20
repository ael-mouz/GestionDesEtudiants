<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

/**
 * Filieres are addressed by their code (for example /api/filiere/DDOFS).
 */
class FiliereController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index()
    {
        $filieres = Filiere::withCount(['inscriptions', 'modules'])->orderBy('codefiliere')->get();

        return response()->json($filieres, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate(Regles::filiere(), Regles::messages());
        $filiere = $this->gestion->saveFiliere($data);

        return response()->json([
            'msg' => 'Filiere bien ajoutée',
            'Filiere' => $filiere,
        ], 201);
    }

    /** A filiere with its modules and students. */
    public function show(string $codefiliere)
    {
        $filiere = $this->find($codefiliere);

        return response()->json([
            'Filiere' => $filiere->load(['modules', 'etudiants'])->loadCount('inscriptions'),
        ], 200);
    }

    public function update(Request $request, string $codefiliere)
    {
        $filiere = $this->find($codefiliere);
        $data = $request->validate(Regles::filiere($filiere), Regles::messages());
        $filiere = $this->gestion->saveFiliere($data, $filiere);

        return response()->json([
            'msg' => 'Filiere bien modifiée',
            'Filiere' => $filiere,
        ], 200);
    }

    /** Delete a filiere with its inscriptions, modules and notes. */
    public function destroy(string $codefiliere)
    {
        $this->find($codefiliere)->delete();

        return response()->json(['msg' => 'Filiere bien supprimée'], 200);
    }

    private function find(string $codefiliere): Filiere
    {
        return Filiere::where('codefiliere', $codefiliere)->firstOrFail();
    }
}
