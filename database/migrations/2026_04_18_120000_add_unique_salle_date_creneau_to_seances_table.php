<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Une salle ne peut accueillir qu’une seule séance par jour et par créneau (heure_debut).
     * Les doublons existants sont supprimés (on conserve la séance avec le plus petit id).
     */
    public function up(): void
    {
        $ids = collect(DB::select('
            SELECT s.id FROM seances AS s
            INNER JOIN seances AS s2
              ON s.salle_id = s2.salle_id
             AND s.date_seance = s2.date_seance
             AND s.heure_debut = s2.heure_debut
             AND s.id > s2.id
        '))->pluck('id');

        if ($ids->isNotEmpty()) {
            DB::table('seances')->whereIn('id', $ids->all())->delete();
        }

        Schema::table('seances', function (Blueprint $table) {
            $table->unique(['salle_id', 'date_seance', 'heure_debut'], 'seances_salle_date_creneau_unique');
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropUnique('seances_salle_date_creneau_unique');
        });
    }
};
