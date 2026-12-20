<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Filiere */
class FiliereResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            /** @example DDOFS */
            'codefiliere' => $this->codefiliere,
            /** @example Developpement digital option full stack */
            'libelle' => $this->libelle,
            /** Maximum number of students. */
            'effectif' => $this->effectif,
            /** Number of enrolled students (list and detail only). */
            'inscriptions_count' => $this->whenCounted('inscriptions'),
            /** Number of modules (list only). */
            'modules_count' => $this->whenCounted('modules'),
            'modules' => ModuleResource::collection($this->whenLoaded('modules')),
            'etudiants' => EtudiantResource::collection($this->whenLoaded('etudiants')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
