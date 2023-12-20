<?php

namespace App\Services;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Module;
use Illuminate\Support\Collection;

/**
 * Results shared by V1_API and V2_VIEWS (identical file in both apps).
 * Averages are weighted by module coefficient; a student passes at 10/20.
 */
class ResultatService
{
    public const MOYENNE_VALIDATION = 10;

    /** PV of a filiere: every enrolled student with notes, average, rank and decision. */
    public function pv(Filiere $filiere): array
    {
        $modules = $filiere->modules()->get();
        $etudiants = $filiere->etudiants()
            ->with(['efms' => fn ($q) => $q->whereIn('module_id', $modules->pluck('id'))->with('module')])
            ->orderBy('nom')
            ->get();

        $lignes = $etudiants->map(function (Etudiant $etudiant) use ($modules) {
            $notes = $etudiant->efms->keyBy('module_id');
            $moyenne = $this->moyenne($etudiant->efms);

            return [
                'etudiant' => $etudiant->only(['id', 'cne', 'nom', 'prenom', 'email']),
                'notes' => $modules->mapWithKeys(fn (Module $m) => [$m->codemodule => $notes[$m->id]->note ?? null])->all(),
                'moyenne' => $moyenne,
                'decision' => $this->decision($moyenne),
            ];
        });

        $classes = $lignes->whereNotNull('moyenne')->sortByDesc('moyenne')->values();
        $lignes = $lignes->map(function ($ligne) use ($classes) {
            $position = $classes->search(fn ($l) => $l['etudiant']['id'] === $ligne['etudiant']['id']);
            $ligne['rang'] = $position === false ? null : $position + 1;

            return $ligne;
        })->sortBy(fn ($l) => $l['rang'] ?? PHP_INT_MAX)->values();

        $moyennes = $classes->pluck('moyenne');

        return [
            'filiere' => $filiere->only(['id', 'codefiliere', 'libelle', 'effectif']),
            'modules' => $modules->map->only(['id', 'codemodule', 'libellemodule', 'coef'])->values()->all(),
            'etudiants' => $lignes->all(),
            'resume' => [
                'inscrits' => $etudiants->count(),
                'notes' => $moyennes->count(),
                'moyenne' => $moyennes->isEmpty() ? null : round($moyennes->avg(), 2),
                'max' => $moyennes->max(),
                'min' => $moyennes->min(),
                'admis' => $moyennes->filter(fn ($m) => $m >= self::MOYENNE_VALIDATION)->count(),
            ],
        ];
    }

    /** General average of every filiere. */
    public function moyennesParFiliere(): array
    {
        return Filiere::withCount('inscriptions')->orderBy('codefiliere')->get()
            ->map(fn (Filiere $f) => [
                'id' => $f->id,
                'codefiliere' => $f->codefiliere,
                'libelle' => $f->libelle,
                'effectif' => $f->effectif,
                'inscrits' => $f->inscriptions_count,
                'moyenne' => $this->pv($f)['resume']['moyenne'],
            ])->all();
    }

    /** Transcript of one student, per filiere. */
    public function releve(Etudiant $etudiant): array
    {
        $etudiant->load(['filieres', 'efms.module']);

        return $etudiant->filieres->map(function (Filiere $filiere) use ($etudiant) {
            $efms = $etudiant->efms->filter(fn (Efm $e) => $e->module->filiere_id === $filiere->id)
                ->sortBy(fn (Efm $e) => $e->module->codemodule)->values();
            $moyenne = $this->moyenne($efms);

            return [
                'filiere' => $filiere->only(['id', 'codefiliere', 'libelle']),
                'dateinscription' => $filiere->pivot->dateinscription,
                'efms' => $efms->map(fn (Efm $e) => [
                    'id' => $e->id,
                    'module' => $e->module->only(['id', 'codemodule', 'libellemodule', 'coef']),
                    'note' => $e->note,
                ])->all(),
                'moyenne' => $moyenne,
                'decision' => $this->decision($moyenne),
            ];
        })->values()->all();
    }

    public function dashboard(): array
    {
        $filieres = $this->moyennesParFiliere();
        $moyennes = Etudiant::with('efms.module')->get()
            ->map(fn (Etudiant $e) => $this->moyenne($e->efms))
            ->filter(fn ($m) => $m !== null);

        return [
            'totaux' => [
                'etudiants' => Etudiant::count(),
                'filieres' => count($filieres),
                'inscriptions' => Inscription::count(),
                'modules' => Module::count(),
                'efms' => Efm::count(),
            ],
            'moyenne_generale' => $moyennes->isEmpty() ? null : round($moyennes->avg(), 2),
            'taux_reussite' => $moyennes->isEmpty() ? null
                : round(100 * $moyennes->filter(fn ($m) => $m >= self::MOYENNE_VALIDATION)->count() / $moyennes->count(), 1),
            'filieres' => $filieres,
        ];
    }

    public function moyenne(Collection $efms): ?float
    {
        $coefs = $efms->sum(fn (Efm $e) => $e->module->coef);

        return $coefs ? round($efms->sum(fn (Efm $e) => $e->note * $e->module->coef) / $coefs, 2) : null;
    }

    public function decision(?float $moyenne): ?string
    {
        if ($moyenne === null) {
            return null;
        }

        return $moyenne >= self::MOYENNE_VALIDATION ? 'Admis' : 'Non admis';
    }
}
