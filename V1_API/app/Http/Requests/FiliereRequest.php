<?php

namespace App\Http\Requests;

use App\Models\Filiere;
use App\Services\Regles;
use Illuminate\Foundation\Http\FormRequest;

class FiliereRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $filiere = $this->route('filiere')
            ? Filiere::where('codefiliere', $this->route('filiere'))->first()
            : null;

        return Regles::filiere($filiere);
    }

    public function messages(): array
    {
        return Regles::messages();
    }
}
