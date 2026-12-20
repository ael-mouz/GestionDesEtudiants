<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Services\GestionService;
use App\Services\Regles;
use App\Services\ResultatService;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index()
    {
        $filieres = Filiere::withCount(['inscriptions', 'modules'])->orderBy('codefiliere')->get();

        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $filiere = $this->gestion->saveFiliere($request->validate(Regles::filiere(), Regles::messages()));

        return redirect()->route('filieres.show', $filiere)->with('success', 'Filiere created successfully.');
    }

    /** The filiere page shows its PV (results of every student). */
    public function show(Filiere $filiere, ResultatService $resultats)
    {
        $pv = $resultats->pv($filiere);

        return view('filieres.show', compact('filiere', 'pv'));
    }

    public function edit(Filiere $filiere)
    {
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $this->gestion->saveFiliere($request->validate(Regles::filiere($filiere), Regles::messages()), $filiere);

        return redirect()->route('filieres.show', $filiere)->with('success', 'Filiere updated successfully.');
    }

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();

        return redirect()->route('filieres.index')->with('success', 'Filiere deleted successfully.');
    }
}
