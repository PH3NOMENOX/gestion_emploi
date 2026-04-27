<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Groupe;
use App\Models\Filiere;
use App\Models\Formateur;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use ArPHP\I18N\Arabic;

class CalendrierController extends Controller
{
    public function index(Request $request)
    {
        $groupes = Groupe::with('filiere')->get();
        $filieres = Filiere::all();
        $formateurs = Formateur::all();
        
        \Carbon\Carbon::setLocale('fr');
        $requestedDate = $request->input('week', now()->format('Y-m-d'));
        $startOfWeek = \Carbon\Carbon::parse($requestedDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);
        $weekStartStr = $startOfWeek->format('Y-m-d');
        $weekEndStr = $endOfWeek->format('Y-m-d');

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereDate('date_seance', '>=', $weekStartStr)
            ->whereDate('date_seance', '<=', $weekEndStr);
        
        if ($request->filled('filiere_id')) {
            $query->whereHas('groupe', function($q) use ($request) {
                $q->where('filiere_id', $request->filiere_id);
            });
        }
        
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }

        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }
        
        $seances = $query->get();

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
            '16:00:00' => '16h00 - 18h30'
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
            $debutKey = \App\Models\Seance::canonicalSlotHeureDebut($seance->heure_debut);
            if (isset($timetable[$dateKey][$debutKey])) {
                $timetable[$dateKey][$debutKey][] = $seance;
            }
        }

        $prevWeek = $startOfWeek->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $startOfWeek->copy()->addWeek()->format('Y-m-d');
        $currentWeekLabel = "Semaine du " . $startOfWeek->translatedFormat('d M') . " au " . $endOfWeek->translatedFormat('d M Y');
        $salles = \App\Models\Salle::all();

        return view('admin.calendrier.index', compact('timetable', 'jours', 'creneaux', 'groupes', 'filieres', 'formateurs', 'salles', 'prevWeek', 'nextWeek', 'currentWeekLabel', 'requestedDate'));
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Seance>  $seances
     * @return array{0: array, 1: array, 2: array, 3: float}
     */
    private function buildWeeklyTimetableForPdf($seances): array
    {
        \Carbon\Carbon::setLocale('fr');
        $jours = ['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI'];
        $creneaux = [
            '08:30:00' => '08h30 - 11h00',
            '11:00:00' => '11h00 - 13h30',
            '13:30:00' => '13h30 - 16h00',
            '16:00:00' => '16h00 - 18h30',
        ];

        $timetable = [];
        foreach ($jours as $jour) {
            foreach ($creneaux as $debut => $label) {
                $timetable[$jour][$debut] = null;
            }
        }

        $slotKeys = array_keys($creneaux);

        foreach ($seances as $seance) {
            // Jours en FR (LUNDI, …) : indexation par isoWeekday(), pas translatedFormat (dépend de app.locale).
            $weekdayIndex = (int) $seance->date_seance->isoWeekday();
            if ($weekdayIndex < 1 || $weekdayIndex > 6) {
                continue;
            }
            $dayName = $jours[$weekdayIndex - 1];
            $debutKey = $this->matchPdfCreneauKey(
                $seance->date_seance->format('Y-m-d'),
                $seance->heure_debut,
                $slotKeys
            );
            // Ne pas utiliser isset() : les cases sont initialisées à null, et isset() est false pour null.
            if ($debutKey !== null
                && array_key_exists($dayName, $timetable)
                && array_key_exists($debutKey, $timetable[$dayName])
            ) {
                $timetable[$dayName][$debutKey] = $seance;
            }
        }

        $masseHoraire = $seances->count() * 2.5;

        return [$timetable, $jours, $creneaux, $masseHoraire];
    }

    /**
     * Aligne l’heure de début (formats variables selon SGBD) sur une clé de créneau du PDF (ex. 08:30:00).
     *
     * @param  array<int, string>  $slotKeys
     */
    private function matchPdfCreneauKey(string $dateYmd, mixed $heureBrute, array $slotKeys): ?string
    {
        $raw = trim((string) $heureBrute);
        if ($raw === '') {
            return null;
        }

        $normalized = \Carbon\Carbon::parse($dateYmd.' '.$raw)->format('H:i:s');
        if (in_array($normalized, $slotKeys, true)) {
            return $normalized;
        }

        $hhmm = substr($normalized, 0, 5);
        foreach ($slotKeys as $slot) {
            if (substr((string) $slot, 0, 5) === $hhmm) {
                return $slot;
            }
        }

        return null;
    }

    /**
     * @return array{cmcLogo: ?string, ofpptLogo: ?string, arabicHeadline: string, arabicStamp: string}
     */
    private function pdfBrandingArrays(): array
    {
        $cmcLogoPath = public_path('CMC.png');
        $ofpptLogoPath = public_path('logo.png');

        $cmcLogo = file_exists($cmcLogoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($cmcLogoPath)) : null;
        $ofpptLogo = file_exists($ofpptLogoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($ofpptLogoPath)) : null;

        $arabic = new Arabic;
        $arabicHeadline = $arabic->utf8Glyphs('مكتب التكوين المهني و إنعاش الشغل');
        $arabicStamp = $arabic->utf8Glyphs('مدينة المهن والكفاءات - الرباط');

        return compact('cmcLogo', 'ofpptLogo', 'arabicHeadline', 'arabicStamp');
    }

    public function exportPDF(Request $request)
    {
        \Carbon\Carbon::setLocale('fr');
        $requestedDate = $request->input('week', now()->format('Y-m-d'));
        $startOfWeek = \Carbon\Carbon::parse($requestedDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);
        $weekStartStr = $startOfWeek->format('Y-m-d');
        $weekEndStr = $endOfWeek->format('Y-m-d');

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereDate('date_seance', '>=', $weekStartStr)
            ->whereDate('date_seance', '<=', $weekEndStr);

        // Même logique que CalendrierController::index (filtres cumulés, pas exclusifs).
        if ($request->filled('filiere_id')) {
            $query->whereHas('groupe', function ($q) use ($request) {
                $q->where('filiere_id', $request->filiere_id);
            });
        }
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', (int) $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', (int) $request->formateur_id);
        }
        if ($request->filled('salle_id')) {
            $query->where('salle_id', (int) $request->salle_id);
        }

        $filterTitle = 'Global';
        if ($request->filled('groupe_id')) {
            $filterTitle = 'Groupe : '.(Groupe::find((int) $request->groupe_id)?->code ?? (string) $request->groupe_id);
        } elseif ($request->filled('formateur_id')) {
            $filterTitle = 'Formateur : Mr/Mme '.(Formateur::find((int) $request->formateur_id)?->nom ?? '');
        } elseif (auth()->user()->role === 'formateur') {
            $formateur = auth()->user()->formateur;
            if ($formateur) {
                $query->where('formateur_id', $formateur->id);
                $filterTitle = 'Formateur : Mr/Mme '.$formateur->nom;
            }
        } elseif ($request->filled('salle_id')) {
            $filterTitle = 'Salle : '.\App\Models\Salle::find((int) $request->salle_id)?->code;
        }

        $seances = $query->get();
        [$timetable, $jours, $creneaux, $masseHoraire] = $this->buildWeeklyTimetableForPdf($seances);
        $branding = $this->pdfBrandingArrays();

        $pdf = Pdf::loadView('admin.calendrier.export', array_merge(
            compact('timetable', 'jours', 'creneaux', 'filterTitle', 'startOfWeek', 'endOfWeek', 'masseHoraire'),
            $branding
        ))->setPaper('a4', 'landscape');

        $safeFilename = str_replace(['/', '\\'], '_', $filterTitle);
        $safeFilename = str_replace(' ', '_', $safeFilename);

        return $pdf->stream('Emploi_du_Temps_'.$safeFilename.'.pdf');
    }

    public function exportPDFMultiple(Request $request)
    {
        \Carbon\Carbon::setLocale('fr');

        $rawIds = $request->input('groupe_ids', []);
        if (! is_array($rawIds)) {
            $rawIds = [];
        }
        $ids = array_values(array_unique(array_filter(array_map('intval', $rawIds))));
        if (count($ids) === 0) {
            return back()->withErrors(['groupe_ids' => 'Sélectionnez au moins un groupe pour l’export.']);
        }
        if (count($ids) > 40) {
            return back()->withErrors(['groupe_ids' => 'Maximum 40 groupes par export.']);
        }

        $validIds = Groupe::whereIn('id', $ids)->orderBy('code')->pluck('id')->map(fn ($id) => (int) $id)->all();
        if (count($validIds) !== count($ids)) {
            return back()->withErrors(['groupe_ids' => 'Un ou plusieurs groupes sont invalides.']);
        }

        $requestedDate = $request->input('week', now()->format('Y-m-d'));
        $startOfWeek = \Carbon\Carbon::parse($requestedDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);
        $weekStartStr = $startOfWeek->format('Y-m-d');
        $weekEndStr = $endOfWeek->format('Y-m-d');

        $branding = $this->pdfBrandingArrays();
        $reports = [];

        foreach ($validIds as $groupeId) {
            $groupe = Groupe::find($groupeId);
            $seances = Seance::with(['groupe.filiere', 'formateur', 'salle'])
                ->whereDate('date_seance', '>=', $weekStartStr)
                ->whereDate('date_seance', '<=', $weekEndStr)
                ->where('groupe_id', $groupeId)
                ->get();

            $filterTitle = 'Groupe : '.($groupe?->code ?? (string) $groupeId);
            [$timetable, $jours, $creneaux, $masseHoraire] = $this->buildWeeklyTimetableForPdf($seances);

            $reports[] = array_merge(
                compact('timetable', 'jours', 'creneaux', 'filterTitle', 'masseHoraire', 'startOfWeek', 'endOfWeek'),
                $branding
            );
        }

        $pdf = Pdf::loadView('admin.calendrier.export-multiple', compact('reports'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Emplois_du_Temps_Groupes_'.$startOfWeek->format('Y-m-d').'.pdf');
    }

    public function duplicateWeek(Request $request)
    {
        $sourceDate = $request->input('week');
        $startOfSourceWeek = \Carbon\Carbon::parse($sourceDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfSourceWeek = $startOfSourceWeek->copy()->addDays(5);
        $srcStart = $startOfSourceWeek->format('Y-m-d');
        $srcEnd = $endOfSourceWeek->format('Y-m-d');

        $query = Seance::whereDate('date_seance', '>=', $srcStart)
            ->whereDate('date_seance', '<=', $srcEnd);
        
        // Respect current filters if any
        if ($request->filled('groupe_id')) $query->where('groupe_id', $request->groupe_id);
        if ($request->filled('formateur_id')) $query->where('formateur_id', $request->formateur_id);
        
        $seances = $query->get();
        
        if ($seances->isEmpty()) {
            return back()->withErrors(['Aucune séance trouvée cette semaine pour la duplication.']);
        }
        
        $successCount = 0;
        $failureCount = 0;
        $errors = [];
        
        foreach ($seances as $seance) {
            $newDate = $seance->date_seance->copy()->addWeek();
            
            // Conflict check logic (same as SeanceController)
            $conflict = Seance::where('date_seance', $newDate->format('Y-m-d'))
                ->where('heure_debut', $seance->heure_debut)
                ->where(function($q) use ($seance) {
                    $q->where('groupe_id', $seance->groupe_id)
                      ->orWhere('formateur_id', $seance->formateur_id)
                      ->orWhere('salle_id', $seance->salle_id);
                })
                ->exists();
                
            if (!$conflict) {
                Seance::create([
                    'groupe_id' => $seance->groupe_id,
                    'formateur_id' => $seance->formateur_id,
                    'salle_id' => $seance->salle_id,
                    'date_seance' => $newDate->format('Y-m-d'),
                    'heure_debut' => $seance->heure_debut,
                    'heure_fin' => $seance->heure_fin,
                ]);
                $successCount++;
            } else {
                $failureCount++;
                $errors[] = "Conflit pour {$seance->groupe->code} le " . $newDate->translatedFormat('l d M') . " à " . substr($seance->heure_debut, 0, 5);
            }
        }
        
        $message = "{$successCount} séances ont été dupliquées avec succès.";
        if ($failureCount > 0) {
            $message .= " Cependant, {$failureCount} séances ont été ignorées pour cause de conflit.";
        }
        
        return back()->with('success', $message)->withErrors($errors);
    }
}
