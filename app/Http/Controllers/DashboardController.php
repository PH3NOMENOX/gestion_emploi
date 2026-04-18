<?php

namespace App\Http\Controllers;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    private const CRENEAUX_PAR_JOUR = 4;

    private const JOURS_OUVRES = 6;

    private const DUREE_SEANCE_HEURES = 2.5;

    private const FORMATEUR_SURCHARGE_HEURES = 20.0;

    private const SALLE_SATURATION_FORTE = 80.0;

    private const SALLE_SOUS_UTILISEE_PCT = 25.0;

    public function index(): View
    {
        Carbon::setLocale('fr');

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(5);
        $weekStartStr = $weekStart->format('Y-m-d');
        $weekEndStr = $weekEnd->format('Y-m-d');

        $weekDates = [];
        for ($i = 0; $i < self::JOURS_OUVRES; $i++) {
            $weekDates[] = $weekStart->copy()->addDays($i)->format('Y-m-d');
        }

        $maxSlotsSalle = self::JOURS_OUVRES * self::CRENEAUX_PAR_JOUR;

        $seancesWeek = Seance::query()
            ->whereBetween('date_seance', [$weekStartStr, $weekEndStr])
            ->get(['groupe_id', 'formateur_id', 'salle_id', 'date_seance']);

        $countBySalle = $seancesWeek->groupBy('salle_id')->map->count();

        $sallesSaturees = [];
        $sallesSousUtilisees = [];
        foreach (Salle::orderBy('code')->get() as $salle) {
            $n = (int) ($countBySalle[$salle->id] ?? 0);
            $pct = $maxSlotsSalle > 0 ? round(100 * $n / $maxSlotsSalle, 1) : 0.0;
            $row = (object) ['salle' => $salle, 'seances' => $n, 'pct' => $pct];
            if ($pct > self::SALLE_SATURATION_FORTE) {
                $sallesSaturees[] = $row;
            }
            if ($pct < self::SALLE_SOUS_UTILISEE_PCT) {
                $sallesSousUtilisees[] = $row;
            }
        }

        $formateurDayCounts = [];
        foreach ($seancesWeek as $s) {
            $fid = (int) $s->formateur_id;
            $d = $s->date_seance->format('Y-m-d');
            if (! isset($formateurDayCounts[$fid])) {
                $formateurDayCounts[$fid] = [];
            }
            $formateurDayCounts[$fid][$d] = ($formateurDayCounts[$fid][$d] ?? 0) + 1;
        }

        $countByFormateur = $seancesWeek->groupBy('formateur_id')->map->count();

        $formateursSurcharge = [];
        $formateursTrous = [];
        foreach (Formateur::orderBy('nom')->orderBy('prenom')->get() as $f) {
            $cnt = (int) ($countByFormateur[$f->id] ?? 0);
            $heures = $cnt * self::DUREE_SEANCE_HEURES;
            if ($heures > self::FORMATEUR_SURCHARGE_HEURES) {
                $formateursSurcharge[] = (object) [
                    'formateur' => $f,
                    'heures' => round($heures, 1),
                    'seances' => $cnt,
                ];
            }
            $emptyDays = 0;
            $parJour = $formateurDayCounts[$f->id] ?? [];
            foreach ($weekDates as $d) {
                if (($parJour[$d] ?? 0) === 0) {
                    $emptyDays++;
                }
            }
            if ($emptyDays >= 2 && $cnt >= 3) {
                $formateursTrous[] = (object) [
                    'formateur' => $f,
                    'jours_vides' => $emptyDays,
                    'seances' => $cnt,
                ];
            }
        }

        $groupeDayCounts = [];
        foreach ($seancesWeek as $s) {
            $gid = (int) $s->groupe_id;
            $d = $s->date_seance->format('Y-m-d');
            if (! isset($groupeDayCounts[$gid])) {
                $groupeDayCounts[$gid] = [];
            }
            $groupeDayCounts[$gid][$d] = ($groupeDayCounts[$gid][$d] ?? 0) + 1;
        }

        $groupeAlertes = [];
        foreach (Groupe::with('filiere')->orderBy('code')->get() as $groupe) {
            foreach ($weekDates as $d) {
                $c = (int) ($groupeDayCounts[$groupe->id][$d] ?? 0);
                $label = Carbon::parse($d)->translatedFormat('l d M');
                if ($c === 0) {
                    $groupeAlertes[] = (object) [
                        'type' => 'sans_seance',
                        'groupe' => $groupe,
                        'label' => $label,
                        'count' => 0,
                    ];
                } elseif ($c < self::CRENEAUX_PAR_JOUR) {
                    $groupeAlertes[] = (object) [
                        'type' => 'sous_plafond',
                        'groupe' => $groupe,
                        'label' => $label,
                        'count' => $c,
                    ];
                }
            }
        }

        $kpiGroupes = Groupe::count();
        $kpiFormateurs = Formateur::count();
        $kpiSalles = Salle::count();
        $kpiSeancesSemaine = $seancesWeek->count();

        $weekLabel = 'Semaine du '.$weekStart->translatedFormat('d M').' au '.$weekEnd->translatedFormat('d M Y');

        return view('admin.dashboard', compact(
            'weekLabel',
            'kpiGroupes',
            'kpiFormateurs',
            'kpiSalles',
            'kpiSeancesSemaine',
            'sallesSaturees',
            'sallesSousUtilisees',
            'formateursSurcharge',
            'formateursTrous',
            'groupeAlertes'
        ));
    }
}
