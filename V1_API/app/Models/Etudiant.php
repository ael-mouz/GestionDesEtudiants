<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\Fichiers;

class Etudiant extends Model
{
    use HasFactory;

    protected $table = 'etudiants';

    protected $fillable = [
        'cne',
        'nom',
        'prenom',
        'email',
        'ville',
        'datenaissance',
        'photo',
        'cv',
    ];

    protected $casts = [
        'datenaissance' => 'date:Y-m-d',
    ];

    protected $appends = ['photo_url', 'cv_url'];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'etudiant_id');
    }

    public function filieres()
    {
        return $this->belongsToMany(Filiere::class, 'inscriptions', 'etudiant_id', 'filiere_id')
            ->withPivot('dateinscription')
            ->withTimestamps();
    }

    public function efms()
    {
        return $this->hasMany(Efm::class, 'etudiant_id');
    }

    public function getNomCompletAttribute(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return Fichiers::url($this->photo);
    }

    public function getCvUrlAttribute(): ?string
    {
        return Fichiers::url($this->cv);
    }
}
