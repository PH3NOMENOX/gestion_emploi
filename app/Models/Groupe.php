<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    /** @use HasFactory<\Database\Factories\GroupeFactory> */
    use HasFactory;

    protected $fillable = ['code', 'filiere_id', 'annee'];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
}
