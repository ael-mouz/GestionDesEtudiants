<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Inscription */
class InscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            /** @format date */
            'dateinscription' => $this->dateinscription?->format('Y-m-d'),
            'etudiant_id' => $this->etudiant_id,
            'filiere_id' => $this->filiere_id,
            'etudiant' => new EtudiantResource($this->whenLoaded('etudiant')),
            'filiere' => new FiliereResource($this->whenLoaded('filiere')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
