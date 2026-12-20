<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Efm */
class EfmResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            /**
             * Note out of 20.
             * @var float
             * @example 14.5
             */
            'note' => $this->note,
            'etudiant_id' => $this->etudiant_id,
            'module_id' => $this->module_id,
            'etudiant' => new EtudiantResource($this->whenLoaded('etudiant')),
            'module' => new ModuleResource($this->whenLoaded('module')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
