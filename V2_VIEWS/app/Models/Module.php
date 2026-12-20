<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $table = 'modules';

    protected $fillable = [
        'codemodule',
        'libellemodule',
        'coef',
        'filiere_id',
    ];

    protected $casts = [
        'coef' => 'integer',
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }

    public function efms()
    {
        return $this->hasMany(Efm::class, 'module_id');
    }
}
