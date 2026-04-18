<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salle;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Salle::create([
                'code' => 'SC-0' . $i,
                'type' => 'salle de cours',
                'capacite' => 30
            ]);
        }

        for ($i = 1; $i <= 10; $i++) {
            Salle::create([
                'code' => 'SM-' . ($i < 10 ? '0'.$i : $i),
                'type' => 'Salle Multimedia',
                'capacite' => 25
            ]);
        }
    }
}
