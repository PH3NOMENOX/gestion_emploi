<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    /** @use HasFactory<\Database\Factories\SeanceFactory> */
    use HasFactory;

    protected $fillable = ['groupe_id', 'formateur_id', 'salle_id', 'date_seance', 'heure_debut', 'heure_fin'];

    protected $casts = [
        'date_seance' => 'date',
    ];

    public function getJourAttribute()
    {
        $days = [
            0 => 'Dimanche', 1 => 'Lundi', 2 => 'Mardi',
            3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi',
        ];
        return $days[$this->date_seance->dayOfWeek];
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}
