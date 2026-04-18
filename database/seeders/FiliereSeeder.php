<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciennes filières pour éviter les doublons
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Filiere::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1ère Année (Troncs Communs)
        $dd = Filiere::create(['nom' => 'Digital Design', 'code' => 'DD', 'niveau' => '1ère année']);
        $dev = Filiere::create(['nom' => 'Développement Digital', 'code' => 'DEV', 'niveau' => '1ère année']);
        $ia = Filiere::create(['nom' => 'Intelligence Artificielle', 'code' => 'IA', 'niveau' => '1ère année']);
        $id = Filiere::create(['nom' => 'Infrastructure Digitale', 'code' => 'ID', 'niveau' => '1ère année']);

        // 2ème Année (Options)
        // Digital Design Options
        Filiere::create(['nom' => 'Digital Design option UI Designer', 'code' => 'UI', 'niveau' => '2ème année', 'parent_id' => $dd->id]);
        Filiere::create(['nom' => 'Digital Design option UX Designer', 'code' => 'UX', 'niveau' => '2ème année', 'parent_id' => $dd->id]);

        // Développement Digital Options
        Filiere::create(['nom' => 'Développement Digital option Applications Mobiles', 'code' => 'AM', 'niveau' => '2ème année', 'parent_id' => $dev->id]);
        Filiere::create(['nom' => 'Développement Digital option Web Full Stack', 'code' => 'WFS', 'niveau' => '2ème année', 'parent_id' => $dev->id]);

        // Intelligence Artificielle Options
        Filiere::create(['nom' => 'Intelligence Artificielle option Assistant Data Analyst', 'code' => 'ADA', 'niveau' => '2ème année', 'parent_id' => $ia->id]);
        Filiere::create(['nom' => 'Intelligence Artificielle option Développeur Chatbots', 'code' => 'DC', 'niveau' => '2ème année', 'parent_id' => $ia->id]);

        // Infrastructure Digitale Options
        Filiere::create(['nom' => 'Infrastructure Digitale option Cyber sécurité', 'code' => 'CS', 'niveau' => '2ème année', 'parent_id' => $id->id]);
        Filiere::create(['nom' => 'Infrastructure Digitale option Systèmes et Réseaux', 'code' => 'SR', 'niveau' => '2ème année', 'parent_id' => $id->id]);
    }
}
