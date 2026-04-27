<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEmploiController extends Controller
{
    /**
     * Consultation publique de l’emploi du temps par groupe (sans authentification).
     */
    public function index(Request $request): View
    {
        $request->merge([
            'groupe_id' => $request->filled('groupe_id') ? (int) $request->input('groupe_id') : null,
            'filiere_id' => $request->filled('filiere_id') ? (int) $request->input('filiere_id') : null,
        ]);

        $validated = $request->validate([
            'week' => ['nullable', 'date'],
            'groupe_id' => ['nullable', 'integer', 'exists:groupes,id'],
            'filiere_id' => ['nullable', 'integer', 'exists:filieres,id'],
        ]);

        $groupes = Groupe::with('filiere')->orderBy('filiere_id')->orderBy('code')->get();
        $filieres = Filiere::orderBy('nom')->get();

        \Carbon\Carbon::setLocale('fr');
        $requestedDate = $validated['week'] ?? now()->format('Y-m-d');
        $startOfWeek = \Carbon\Carbon::parse($requestedDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);

        $filiereId = $validated['filiere_id'] ?? null;
        $groupeId = $validated['groupe_id'] ?? null;
        $selectedGroupe = $groupeId ? Groupe::with('filiere')->find($groupeId) : null;

        // Si une filière est choisie, le groupe affiché doit lui appartenir (sinon on réinitialise la sélection)
        if ($selectedGroupe && $filiereId !== null && (int) $selectedGroupe->filiere_id !== (int) $filiereId) {
            $groupeId = null;
            $selectedGroupe = null;
        }

        $seances = collect();
        if ($selectedGroupe) {
            $weekStartStr = $startOfWeek->format('Y-m-d');
            $weekEndStr = $endOfWeek->format('Y-m-d');
            $seances = Seance::with(['groupe.filiere', 'formateur', 'salle'])
                ->where('groupe_id', $selectedGroupe->id)
                ->whereDate('date_seance', '>=', $weekStartStr)
                ->whereDate('date_seance', '<=', $weekEndStr)
                ->get();
        }

        $timetable = [];
        $jours = [];
        for ($i = 0; $i < 6; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $jours[$currentDay->format('Y-m-d')] = ucfirst($currentDay->translatedFormat('l d M'));
        }

        $creneaux = [
            '08:30:00' => '08h30 - 11h00',
            '11:00:00' => '11h00 - 13h30',
            '13:30:00' => '13h30 - 16h00',
            '16:00:00' => '16h00 - 18h30',
        ];

        foreach ($jours as $dateKey => $label) {
            foreach ($creneaux as $debut => $cLabel) {
                $timetable[$dateKey][$debut] = [];
            }
        }

        foreach ($seances as $seance) {
            $dateKey = $seance->date_seance->format('Y-m-d');
            if (! isset($timetable[$dateKey])) {
                continue;
            }
            $debutKey = Seance::canonicalSlotHeureDebut($seance->heure_debut);
            if (isset($timetable[$dateKey][$debutKey])) {
                $timetable[$dateKey][$debutKey][] = $seance;
            }
        }

        $prevWeek = $startOfWeek->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $startOfWeek->copy()->addWeek()->format('Y-m-d');
        $currentWeekLabel = 'Semaine du '.$startOfWeek->translatedFormat('d M').' au '.$endOfWeek->translatedFormat('d M Y');

        return view('public.emploi', compact(
            'groupes',
            'filieres',
            'filiereId',
            'timetable',
            'jours',
            'creneaux',
            'prevWeek',
            'nextWeek',
            'currentWeekLabel',
            'requestedDate',
            'selectedGroupe',
            'groupeId'
        ));
    }
}
