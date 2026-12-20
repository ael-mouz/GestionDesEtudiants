<?php

namespace App\Http\Controllers;

use App\Http\Resources\FiliereResource;
use App\Models\Filiere;
use App\Services\GestionService;
use App\Http\Requests\FiliereRequest;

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

        return FiliereResource::collection($filieres);
    }

    public function store(FiliereRequest $request)
    {
        $filiere = $this->gestion->saveFiliere($request->validated());

        return response()->json([
            'msg' => 'Filiere bien ajoutée',
            'Filiere' => new FiliereResource($filiere),
        ], 201);
    }

    /** A filiere with its modules and students. */
    public function show(string $codefiliere)
    {
        $filiere = $this->find($codefiliere);

        return response()->json([
            'Filiere' => new FiliereResource($filiere->load(['modules', 'etudiants'])->loadCount('inscriptions')),
        ], 200);
    }

    public function update(FiliereRequest $request, string $codefiliere)
    {
        $filiere = $this->gestion->saveFiliere($request->validated(), $this->find($codefiliere));

        return response()->json([
            'msg' => 'Filiere bien modifiée',
            'Filiere' => new FiliereResource($filiere),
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
