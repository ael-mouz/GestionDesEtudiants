<?php

namespace App\Http\Controllers;

use App\Http\Resources\ModuleResource;
use App\Models\Module;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    /**
     * List modules. Filter with `filiere_id`.
     *
     * Add `per_page` (1 to 100) or `page` to get one page: { data, links, meta }.
     * Without them the whole list is returned as an array.
     */
    public function index(Request $request)
    {
        $request->validate(['page' => 'integer|min:1', 'per_page' => 'integer|min:1|max:100']);

        $modules = $this->liste($request, Module::with('filiere:id,codefiliere,libelle')
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->where('filiere_id', $id))
            ->orderBy('filiere_id')->orderBy('codemodule'));

        return ModuleResource::collection($modules);
    }

    public function store(Request $request)
    {
        $data = $request->validate(Regles::module(), Regles::messages());
        $module = $this->gestion->saveModule($data);

        return response()->json([
            'msg' => 'Module bien ajouté',
            'Module' => new ModuleResource($module->load('filiere')),
        ], 201);
    }

    public function show(Module $module)
    {
        return response()->json(['Module' => new ModuleResource($module->load(['filiere', 'efms.etudiant']))], 200);
    }

    public function update(Request $request, Module $module)
    {
        $data = $request->validate(Regles::module($module), Regles::messages());
        $module = $this->gestion->saveModule($data, $module);

        return response()->json([
            'msg' => 'Module bien modifié',
            'Module' => new ModuleResource($module->load('filiere')),
        ], 200);
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return response()->json(['msg' => 'Module bien supprimé'], 200);
    }
}
