<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Groupe;

class GroupeSeeder extends Seeder
{
    public function run(): void
    {
        Groupe::create([
            'code' => 'DEV101',
            'filiere_id' => 2, // Développement Digital
            'annee' => '1ere annee'
        ]);

        Groupe::create([
            'code' => 'DEVOWFS201',
            'filiere_id' => 2, // Développement Digital
            'annee' => '2eme annee'
        ]);
    }
}
