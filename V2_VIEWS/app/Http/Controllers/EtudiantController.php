<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Services\GestionService;
use App\Services\Regles;
use App\Services\ResultatService;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function __construct(private GestionService $gestion)
    {
    }

    public function index(Request $request)
    {
        $etudiants = Etudiant::with('filieres:id,codefiliere')
            ->when($request->query('search'), function ($q, $search) {
                $like = '%'.mb_strtolower($search).'%';
                $q->where(fn ($q) => $q->whereRaw('lower(nom) like ?', [$like])
                    ->orWhereRaw('lower(prenom) like ?', [$like])
                    ->orWhereRaw('lower(cne) like ?', [$like])
                    ->orWhereRaw('lower(email) like ?', [$like]));
            })
            ->when($request->integer('filiere_id'), fn ($q, $id) => $q->whereHas('filieres', fn ($q) => $q->where('filieres.id', $id)))
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        $filieres = Filiere::orderBy('codefiliere')->get();

        return view('etudiants.index', compact('etudiants', 'filieres'));
    }

    public function create()
    {
        return view('etudiants.create');
    }

    public function store(Request $request)
    {
        $etudiant = $this->gestion->saveEtudiant($request->validate(Regles::etudiant(), Regles::messages()));

        return redirect()->route('etudiants.show', $etudiant)->with('success', 'Student created successfully.');
    }

    public function show(Etudiant $etudiant, ResultatService $resultats)
    {
        $releve = $resultats->releve($etudiant);

        return view('etudiants.show', compact('etudiant', 'releve'));
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $this->gestion->saveEtudiant($request->validate(Regles::etudiant($etudiant), Regles::messages()), $etudiant);

        return redirect()->route('etudiants.show', $etudiant)->with('success', 'Student updated successfully.');
    }

    public function destroy(Etudiant $etudiant)
    {
        $this->gestion->deleteEtudiant($etudiant);

        return redirect()->route('etudiants.index')->with('success', 'Student deleted successfully.');
    }
}
