<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Services\GestionService;
use App\Services\Regles;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index(Request $request)
    {
        $inscriptions = Inscription::with('etudiant', 'filiere')
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->where('filiere_id', $id))
            ->latest('dateinscription')
            ->paginate(15)
            ->withQueryString();
        $filieres = Filiere::orderBy('codefiliere')->get();

        return view('inscriptions.index', compact('inscriptions', 'filieres'));
    }

    public function create()
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        $filieres = Filiere::withCount('inscriptions')->orderBy('codefiliere')->get();

        return view('inscriptions.create', compact('etudiants', 'filieres'));
    }

    public function store(Request $request)
    {
        $this->gestion->saveInscription($request->validate(Regles::inscription(), Regles::messages()));

        return redirect()->route('inscriptions.index')->with('success', 'Inscription created successfully.');
    }

    public function show(Inscription $inscription)
    {
        $inscription->load('etudiant', 'filiere');

        return view('inscriptions.show', compact('inscription'));
    }

    public function edit(Inscription $inscription)
    {
        $etudiants = Etudiant::orderBy('nom')->get();
        $filieres = Filiere::withCount('inscriptions')->orderBy('codefiliere')->get();

        return view('inscriptions.edit', compact('inscription', 'etudiants', 'filieres'));
    }

    public function update(Request $request, Inscription $inscription)
    {
        $this->gestion->saveInscription($request->validate(Regles::inscription($inscription), Regles::messages()), $inscription);

        return redirect()->route('inscriptions.index')->with('success', 'Inscription updated successfully.');
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return back()->with('success', 'Inscription deleted successfully.');
    }
}
