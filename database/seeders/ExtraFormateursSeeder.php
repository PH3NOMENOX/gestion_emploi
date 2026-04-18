<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Formateur;

class ExtraFormateursSeeder extends Seeder
{
    public function run()
    {
        $nouveaux = [
            ['nom' => 'Guelsa', 'prenom' => 'Mouna', 'email' => 'mouna.guelsa@cmc.ma', 'matricule' => 'F-002'],
            ['nom' => 'Barra', 'prenom' => 'Ayoub', 'email' => 'ayoub.barra@cmc.ma', 'matricule' => 'F-003'],
            ['nom' => 'Issouani', 'prenom' => 'Fouad', 'email' => 'fouad.issouani@cmc.ma', 'matricule' => 'F-004'],
            ['nom' => 'Ourrahte', 'prenom' => 'Malak', 'email' => 'malak.ourrahte@cmc.ma', 'matricule' => 'F-005'],
        ];

        foreach ($nouveaux as $formateur) {
            $user = User::firstOrCreate(
                ['email' => $formateur['email']],
                [
                    'name' => $formateur['prenom'] . ' ' . $formateur['nom'],
                    'password' => Hash::make('password'),
                    'role' => 'formateur'
                ]
            );

            Formateur::firstOrCreate(
                ['email' => $formateur['email']],
                [
                    'matricule' => $formateur['matricule'],
                    'nom' => $formateur['nom'],
                    'prenom' => $formateur['prenom'],
                    'telephone' => '0600000000',
                    'specialite' => 'Développement Digital',
                    'user_id' => $user->id
                ]
            );
        }
    }
}
