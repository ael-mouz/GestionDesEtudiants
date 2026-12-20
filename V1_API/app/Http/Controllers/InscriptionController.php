<?php

namespace App\Http\Controllers;

use App\Http\Resources\InscriptionResource;
use App\Models\Inscription;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    /**
     * List inscriptions. Filter with `etudiant_id` and `filiere_id`.
     *
     * Add `per_page` (1 to 100) or `page` to get one page: { data, links, meta }.
     * Without them the whole list is returned as an array.
     */
    public function index(Request $request)
    {
        $request->validate(['page' => 'integer|min:1', 'per_page' => 'integer|min:1|max:100']);

        $inscriptions = $this->liste($request, Inscription::with(['etudiant', 'filiere'])
            ->when($request->integer('etudiant_id'), fn ($q, $id) => $q->where('etudiant_id', $id))
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->where('filiere_id', $id))
            ->latest('dateinscription'));

        return InscriptionResource::collection($inscriptions);
    }

    /** Enroll a student in a filiere. Fails when the filiere is full. */
    public function store(Request $request)
    {
        $data = $request->validate(Regles::inscription(), Regles::messages());
        $inscription = $this->gestion->saveInscription($data);

        return response()->json([
            'msg' => 'Inscription bien ajoutée',
            'inscription' => new InscriptionResource($inscription->load(['etudiant', 'filiere'])),
        ], 201);
    }

    public function show(Inscription $inscription)
    {
        return response()->json(['inscription' => new InscriptionResource($inscription->load(['etudiant', 'filiere']))], 200);
    }

    public function update(Request $request, Inscription $inscription)
    {
        $data = $request->validate(Regles::inscription($inscription), Regles::messages());
        $inscription = $this->gestion->saveInscription($data, $inscription);

        return response()->json([
            'msg' => 'Inscription bien modifiée',
            'inscription' => new InscriptionResource($inscription->load(['etudiant', 'filiere'])),
        ], 200);
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return response()->json(['msg' => 'Inscription bien supprimée'], 200);
    }
}
