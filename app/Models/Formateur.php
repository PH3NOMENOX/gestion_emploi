<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formateur extends Model
{
    /** @use HasFactory<\Database\Factories\FormateurFactory> */
    use HasFactory;

    protected $fillable = ['matricule', 'nom', 'prenom', 'email', 'telephone', 'specialite', 'user_id', 'salle_id'];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preferredSalle()
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }
}
