<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Etudiant */
class EtudiantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            /** @example R130245871 */
            'cne' => $this->cne,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'ville' => $this->ville,
            /** @format date */
            'datenaissance' => $this->datenaissance?->format('Y-m-d'),
            /** Stored path of the photo (use photo_url to show it). */
            'photo' => $this->photo,
            /** Stored path of the CV (use cv_url to open it). */
            'cv' => $this->cv,
            'photo_url' => $this->photo_url,
            'cv_url' => $this->cv_url,
            'filieres' => FiliereResource::collection($this->whenLoaded('filieres')),
            'efms' => EfmResource::collection($this->whenLoaded('efms')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
