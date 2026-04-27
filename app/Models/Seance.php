<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    /** Créneaux fixes de la grille (doit rester aligné avec CalendrierController / drag & drop). */
    public const SLOT_HEURES = ['08:30:00', '11:00:00', '13:30:00', '16:00:00'];

    /**
     * Ramène une heure (BDD, requête, etc.) vers l’une des 4 clés de créneau pour affichage et contraintes.
     */
    public static function canonicalSlotHeureDebut(mixed $time): string
    {
        if ($time === null || $time === '') {
            return self::SLOT_HEURES[0];
        }
        $parsed = Carbon::parse($time)->format('H:i:s');
        if (in_array($parsed, self::SLOT_HEURES, true)) {
            return $parsed;
        }
        $sec = Carbon::parse($parsed)->secondsSinceMidnight();
        $best = self::SLOT_HEURES[0];
        $bestDiff = PHP_INT_MAX;
        foreach (self::SLOT_HEURES as $slot) {
            $slotSec = Carbon::parse($slot)->secondsSinceMidnight();
            $diff = abs($sec - $slotSec);
            if ($diff < $bestDiff) {
                $bestDiff = $diff;
                $best = $slot;
            }
        }

        return $best;
    }

    /**
     * Une autre séance occupe déjà cette salle à cette date et ce créneau (même jour, même heure de début de slot).
     */
    public static function salleOccupeePourCreneau(int $salleId, string $dateYmd, mixed $heureDebut, ?int $exceptSeanceId = null): bool
    {
        $heure = static::canonicalSlotHeureDebut($heureDebut);

        $q = static::query()
            ->where('salle_id', $salleId)
            ->whereDate('date_seance', $dateYmd)
            ->where('heure_debut', $heure);

        if ($exceptSeanceId !== null) {
            $q->where('id', '!=', $exceptSeanceId);
        }

        return $q->exists();
    }

    /** Fin de créneau officielle (2 h 30) pour chaque début de slot. */
    public static function heureFinForSlotDebut(string $debutCanonique): string
    {
        $map = [
            '08:30:00' => '11:00:00',
            '11:00:00' => '13:30:00',
            '13:30:00' => '16:00:00',
            '16:00:00' => '18:30:00',
        ];

        return $map[$debutCanonique] ?? Carbon::parse($debutCanonique)->addMinutes(150)->format('H:i:s');
    }

    /** @use HasFactory<\Database\Factories\SeanceFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Seance $seance) {
            if ($seance->heure_debut === null || $seance->heure_debut === '') {
                return;
            }
            $canon = static::canonicalSlotHeureDebut($seance->heure_debut);
            $seance->heure_debut = $canon;
            $seance->heure_fin = static::heureFinForSlotDebut($canon);
            if ($seance->date_seance !== null) {
                $seance->date_seance = Carbon::parse($seance->date_seance)->toDateString();
            }
        });
    }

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
