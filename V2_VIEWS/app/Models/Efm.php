<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Efm extends Model
{
    use HasFactory;

    protected $table = 'efms';

    protected $fillable = [
        'note',
        'etudiant_id',
        'module_id',
    ];

    protected $casts = [
        'note' => 'float',
    ];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }
}
