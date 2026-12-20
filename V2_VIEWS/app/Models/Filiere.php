<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    protected $table = 'filieres';

    protected $fillable = [
        'codefiliere',
        'libelle',
        'effectif',
    ];

    protected $casts = [
        'effectif' => 'integer',
    ];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'filiere_id');
    }

    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'inscriptions', 'filiere_id', 'etudiant_id')
            ->withPivot('dateinscription')
            ->withTimestamps();
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'filiere_id')->orderBy('codemodule');
    }

    /** Number of free places left in the filiere. */
    public function placesRestantes(): int
    {
        return max(0, $this->effectif - $this->inscriptions()->count());
    }
}
