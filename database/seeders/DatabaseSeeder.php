<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Formateur;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Setup Admin
        User::create([
            'name' => 'Admin CMC',
            'email' => 'admin@cmc.ma',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Setup Formateur Test
        $fUser = User::create([
            'name' => 'Imane Fritet',
            'email' => 'imane@cmc.ma',
            'password' => Hash::make('password'),
            'role' => 'formateur'
        ]);

        Formateur::create([
            'matricule' => 'F-001',
            'nom' => 'Fritet',
            'prenom' => 'Imane',
            'email' => 'imane@cmc.ma',
            'telephone' => '0600000000',
            'specialite' => 'Développement Digital',
            'user_id' => $fUser->id
        ]);
        
        $sUser = User::create([
            'name' => 'Stagiaire DEV101',
            'email' => 'stagiaire@cmc.ma',
            'password' => Hash::make('password'),
            'role' => 'stagiaire'
        ]);

        $this->call([
            FiliereSeeder::class,
            SalleSeeder::class,
            GroupeSeeder::class,
            ExtraFormateursSeeder::class,
        ]);
    }
}
