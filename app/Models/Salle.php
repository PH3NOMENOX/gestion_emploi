<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    /** @use HasFactory<\Database\Factories\SalleFactory> */
    use HasFactory;

    protected $fillable = ['code', 'type', 'capacite'];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
}
