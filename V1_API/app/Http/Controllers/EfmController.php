<?php

namespace App\Http\Controllers;

use App\Http\Resources\EfmResource;
use App\Models\Efm;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class EfmController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    /**
     * List EFM notes. Filter with `etudiant_id`, `module_id` and `filiere_id`.
     *
     * Add `per_page` (1 to 100) or `page` to get one page: { data, links, meta }.
     * Without them the whole list is returned as an array.
     */
    public function index(Request $request)
    {
        $request->validate(['page' => 'integer|min:1', 'per_page' => 'integer|min:1|max:100']);

        $efms = $this->liste($request, Efm::with(['etudiant', 'module.filiere:id,codefiliere'])
            ->when($request->integer('etudiant_id'), fn ($q, $id) => $q->where('etudiant_id', $id))
            ->when($request->integer('module_id'), fn ($q, $id) => $q->where('module_id', $id))
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->whereHas('module', fn ($q) => $q->where('filiere_id', $id)))
            ->latest('id'));

        return EfmResource::collection($efms);
    }

    /** Record a note out of 20. The student must be enrolled in the module's filiere. */
    public function store(Request $request)
    {
        $data = $request->validate(Regles::efm(), Regles::messages());
        $efm = $this->gestion->saveEfm($data);

        return response()->json([
            'msg' => 'Note bien ajoutée',
            'efm' => new EfmResource($efm->load(['etudiant', 'module'])),
        ], 201);
    }

    public function show(Efm $efm)
    {
        return response()->json(['efm' => new EfmResource($efm->load(['etudiant', 'module.filiere']))], 200);
    }

    public function update(Request $request, Efm $efm)
    {
        $data = $request->validate(Regles::efm($efm), Regles::messages());
        $efm = $this->gestion->saveEfm($data, $efm);

        return response()->json([
            'msg' => 'Note bien modifiée',
            'efm' => new EfmResource($efm->load(['etudiant', 'module'])),
        ], 200);
    }

    public function destroy(Efm $efm)
    {
        $efm->delete();

        return response()->json(['msg' => 'Note bien supprimée'], 200);
    }
}
