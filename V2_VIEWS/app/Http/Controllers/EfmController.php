<?php

namespace App\Http\Controllers;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Module;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class EfmController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index(Request $request)
    {
        $efms = Efm::with(['etudiant', 'module.filiere'])
            ->when($request->integer('module_id'), fn ($q, $id) => $q->where('module_id', $id))
            ->when($request->integer('etudiant_id'), fn ($q, $id) => $q->where('etudiant_id', $id))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();
        $modules = Module::with('filiere')->orderBy('filiere_id')->orderBy('codemodule')->get();

        return view('efms.index', compact('efms', 'modules'));
    }

    public function create()
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        $modules = Module::with('filiere')->orderBy('filiere_id')->orderBy('codemodule')->get();

        return view('efms.create', compact('etudiants', 'modules'));
    }

    public function store(Request $request)
    {
        $this->gestion->saveEfm($request->validate(Regles::efm(), Regles::messages()));

        return redirect()->route('efms.index')->with('success', 'Note saved successfully.');
    }

    public function show(Efm $efm)
    {
        $efm->load('etudiant', 'module.filiere');

        return view('efms.show', compact('efm'));
    }

    public function edit(Efm $efm)
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        $modules = Module::with('filiere')->orderBy('filiere_id')->orderBy('codemodule')->get();

        return view('efms.edit', compact('efm', 'etudiants', 'modules'));
    }

    public function update(Request $request, Efm $efm)
    {
        $this->gestion->saveEfm($request->validate(Regles::efm($efm), Regles::messages()), $efm);

        return redirect()->route('efms.index')->with('success', 'Note updated successfully.');
    }

    public function destroy(Efm $efm)
    {
        $efm->delete();

        return back()->with('success', 'Note deleted successfully.');
    }
}
