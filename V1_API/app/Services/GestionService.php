<?php

namespace App\Services;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Module;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Business rules shared by V1_API and V2_VIEWS (identical file in both apps):
 * uploads, filiere capacity, and "a note needs an inscription".
 */
class GestionService
{
    public function saveEtudiant(array $data, ?Etudiant $etudiant = null): Etudiant
    {
        $etudiant ??= new Etudiant();

        $etudiant->fill(Arr::except($data, ['photo', 'cv']));
        $etudiant->photo = $this->upload($data['photo'] ?? null, 'photos', $etudiant->photo);
        $etudiant->cv = $this->upload($data['cv'] ?? null, 'cv', $etudiant->cv);
        $etudiant->save();

        return $etudiant;
    }

    public function deleteEtudiant(Etudiant $etudiant): void
    {
        $etudiant->delete();
        Storage::disk('public')->delete(array_filter([$etudiant->photo, $etudiant->cv]));
    }

    public function saveFiliere(array $data, ?Filiere $filiere = null): Filiere
    {
        $filiere ??= new Filiere();

        if ($filiere->exists && $data['effectif'] < $filiere->inscriptions()->count()) {
            throw ValidationException::withMessages([
                'effectif' => 'The capacity cannot be lower than the number of enrolled students ('.$filiere->inscriptions()->count().').',
            ]);
        }

        $filiere->fill($data)->save();

        return $filiere;
    }

    public function saveInscription(array $data, ?Inscription $inscription = null): Inscription
    {
        $inscription ??= new Inscription();
        $filiere = Filiere::findOrFail($data['filiere_id']);

        $inscrits = $filiere->inscriptions()
            ->when($inscription->exists, fn ($q) => $q->whereKeyNot($inscription->getKey()))
            ->count();

        if ($inscrits >= $filiere->effectif) {
            throw ValidationException::withMessages([
                'filiere_id' => "The filiere {$filiere->codefiliere} is full ({$filiere->effectif} places).",
            ]);
        }

        $inscription->fill($data)->save();

        return $inscription;
    }

    public function saveModule(array $data, ?Module $module = null): Module
    {
        $module ??= new Module();
        $module->fill($data)->save();

        return $module;
    }

    public function saveEfm(array $data, ?Efm $efm = null): Efm
    {
        $efm ??= new Efm();
        $module = Module::findOrFail($data['module_id']);

        $inscrit = Inscription::where('etudiant_id', $data['etudiant_id'])
            ->where('filiere_id', $module->filiere_id)
            ->exists();

        if (! $inscrit) {
            throw ValidationException::withMessages([
                'module_id' => 'The student is not enrolled in the filiere of this module.',
            ]);
        }

        $efm->fill($data)->save();

        return $efm;
    }

    private function upload(?UploadedFile $file, string $folder, ?string $previous): ?string
    {
        if (! $file) {
            return $previous;
        }

        $path = $file->store($folder, 'public');

        if ($previous) {
            Storage::disk('public')->delete($previous);
        }

        return $path;
    }
}
