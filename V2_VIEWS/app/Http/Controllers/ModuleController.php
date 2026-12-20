<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Module;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index(Request $request)
    {
        $modules = Module::with('filiere')
            ->withCount('efms')
            ->withAvg('efms', 'note')
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->where('filiere_id', $id))
            ->orderBy('filiere_id')->orderBy('codemodule')
            ->get();
        $filieres = Filiere::orderBy('codefiliere')->get();

        return view('modules.index', compact('modules', 'filieres'));
    }

    public function create()
    {
        $filieres = Filiere::orderBy('codefiliere')->get();

        return view('modules.create', compact('filieres'));
    }

    public function store(Request $request)
    {
        $this->gestion->saveModule($request->validate(Regles::module(), Regles::messages()));

        return redirect()->route('modules.index')->with('success', 'Module created successfully.');
    }

    public function show(Module $module)
    {
        return redirect()->route('efms.index', ['module_id' => $module->id]);
    }

    public function edit(Module $module)
    {
        $filieres = Filiere::orderBy('codefiliere')->get();

        return view('modules.edit', compact('module', 'filieres'));
    }

    public function update(Request $request, Module $module)
    {
        $this->gestion->saveModule($request->validate(Regles::module($module), Regles::messages()), $module);

        return redirect()->route('modules.index')->with('success', 'Module updated successfully.');
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('modules.index')->with('success', 'Module deleted successfully.');
    }
}
