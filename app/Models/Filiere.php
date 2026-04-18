<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    /** @use HasFactory<\Database\Factories\FiliereFactory> */
    use HasFactory;

    protected $fillable = ['nom', 'code', 'niveau', 'parent_id'];

    public function parent()
    {
        return $this->belongsTo(Filiere::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Filiere::class, 'parent_id');
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }
}
