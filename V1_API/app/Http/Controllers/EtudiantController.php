<?php

namespace App\Http\Controllers;

use App\Http\Resources\EtudiantResource;
use App\Models\Etudiant;
use App\Services\GestionService;
use App\Services\Regles;
use App\Services\ResultatService;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    /**
     * List students. Filter with `search` (name, CNE, email) and `filiere_id`.
     *
     * Add `per_page` (1 to 100) or `page` to get one page: { data, links, meta }.
     * Without them the whole list is returned as an array.
     */
    public function index(Request $request)
    {
        $request->validate(['page' => 'integer|min:1', 'per_page' => 'integer|min:1|max:100']);

        $etudiants = $this->liste($request, Etudiant::with('filieres:id,codefiliere,libelle')
            ->when($request->query('search'), function ($q, $search) {
                $like = '%'.mb_strtolower($search).'%';
                $q->where(fn ($q) => $q->whereRaw('lower(nom) like ?', [$like])
                    ->orWhereRaw('lower(prenom) like ?', [$like])
                    ->orWhereRaw('lower(cne) like ?', [$like])
                    ->orWhereRaw('lower(email) like ?', [$like]));
            })
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->whereHas('filieres', fn ($q) => $q->where('filieres.id', $id)))
            ->orderBy('nom'));

        return EtudiantResource::collection($etudiants);
    }

    /** Create a student. Send as multipart/form-data to include `photo` and `cv`. */
    public function store(Request $request)
    {
        $data = $request->validate(Regles::etudiant(), Regles::messages());
        $etudiant = $this->gestion->saveEtudiant($data);

        return response()->json([
            'msg' => 'Etudiant bien ajouté',
            'etudiant' => new EtudiantResource($etudiant),
        ], 201);
    }

    /** A student with filieres and EFM notes. */
    public function show(Etudiant $etudiant)
    {
        return response()->json([
            'etudiant' => new EtudiantResource($etudiant->load(['filieres', 'efms.module'])),
        ], 200);
    }

    /** Update a student. To upload files, send POST with `_method=PUT` as multipart/form-data. */
    public function update(Request $request, Etudiant $etudiant)
    {
        $data = $request->validate(Regles::etudiant($etudiant), Regles::messages());
        $etudiant = $this->gestion->saveEtudiant($data, $etudiant);

        return response()->json([
            'msg' => 'Etudiant bien modifié',
            'etudiant' => new EtudiantResource($etudiant),
        ], 200);
    }

    public function destroy(Etudiant $etudiant)
    {
        $this->gestion->deleteEtudiant($etudiant);

        return response()->json(['msg' => 'Etudiant bien supprimé'], 200);
    }

    /**
     * Transcript (relevé de notes) of a student per filiere.
     *
     * @response array{
     *   etudiant: EtudiantResource,
     *   releve: array<int, array{
     *     filiere: array{id: int, codefiliere: string, libelle: string},
     *     dateinscription: string,
     *     efms: array<int, array{id: int, module: array{id: int, codemodule: string, libellemodule: string, coef: int}, note: float}>,
     *     moyenne: float|null,
     *     decision: 'Admis'|'Non admis'|null
     *   }>
     * }
     */
    public function releve(Etudiant $etudiant, ResultatService $resultats)
    {
        return response()->json([
            'etudiant' => new EtudiantResource($etudiant),
            'releve' => $resultats->releve($etudiant),
        ], 200);
    }
}
