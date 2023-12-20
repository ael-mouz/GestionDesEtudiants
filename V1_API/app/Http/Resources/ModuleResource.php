<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Module */
class ModuleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            /** @example M101 */
            'codemodule' => $this->codemodule,
            'libellemodule' => $this->libellemodule,
            /** Coefficient used in the weighted average (1 to 10). */
            'coef' => $this->coef,
            'filiere_id' => $this->filiere_id,
            'filiere' => new FiliereResource($this->whenLoaded('filiere')),
            'efms' => EfmResource::collection($this->whenLoaded('efms')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
