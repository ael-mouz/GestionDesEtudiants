<?php

namespace App\Services;

use App\Models\Efm;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Module;
use Illuminate\Validation\Rule;

/**
 * Validation rules shared by V1_API and V2_VIEWS.
 * This file is identical in both apps so they accept the same data.
 */
class Regles
{
    public static function filiere(?Filiere $filiere = null): array
    {
        return [
            'codefiliere' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('filieres', 'codefiliere')->ignore($filiere)],
            'libelle' => ['required', 'string', 'max:255'],
            'effectif' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public static function etudiant(?Etudiant $etudiant = null): array
    {
        return [
            'cne' => ['required', 'string', 'max:20', 'alpha_num', Rule::unique('etudiants', 'cne')->ignore($etudiant)],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('etudiants', 'email')->ignore($etudiant)],
            'ville' => ['nullable', 'string', 'max:100'],
            'datenaissance' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:4096'],
        ];
    }

    public static function inscription(?Inscription $inscription = null): array
    {
        return [
            'dateinscription' => ['required', 'date', 'before_or_equal:today'],
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'etudiant_id' => [
                'required', 'integer', 'exists:etudiants,id',
                Rule::unique('inscriptions', 'etudiant_id')
                    ->where(fn ($q) => $q->where('filiere_id', request('filiere_id')))
                    ->ignore($inscription),
            ],
        ];
    }

    public static function module(?Module $module = null): array
    {
        return [
            'filiere_id' => ['required', 'integer', 'exists:filieres,id'],
            'codemodule' => [
                'required', 'string', 'max:20', 'alpha_dash',
                Rule::unique('modules', 'codemodule')
                    ->where(fn ($q) => $q->where('filiere_id', request('filiere_id')))
                    ->ignore($module),
            ],
            'libellemodule' => ['required', 'string', 'max:255'],
            'coef' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    public static function efm(?Efm $efm = null): array
    {
        return [
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'note' => ['required', 'numeric', 'min:0', 'max:20'],
            'etudiant_id' => [
                'required', 'integer', 'exists:etudiants,id',
                Rule::unique('efms', 'etudiant_id')
                    ->where(fn ($q) => $q->where('module_id', request('module_id')))
                    ->ignore($efm),
            ],
        ];
    }

    public static function messages(): array
    {
        return [
            'etudiant_id.unique' => 'This student already has a record for this selection.',
            'codefiliere.unique' => 'This filiere code is already used.',
            'codemodule.unique' => 'This module code already exists in the filiere.',
        ];
    }
}
