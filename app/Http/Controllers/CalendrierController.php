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
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereBetween('date_seance', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')]);
        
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
            if (isset($timetable[$dateKey])) {
                $timetable[$dateKey][$seance->heure_debut][] = $seance;
            }
        }

        $prevWeek = $startOfWeek->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $startOfWeek->copy()->addWeek()->format('Y-m-d');
        $currentWeekLabel = "Semaine du " . $startOfWeek->translatedFormat('d M') . " au " . $endOfWeek->translatedFormat('d M Y');
        $salles = \App\Models\Salle::all();

        return view('admin.calendrier.index', compact('timetable', 'jours', 'creneaux', 'groupes', 'filieres', 'formateurs', 'salles', 'prevWeek', 'nextWeek', 'currentWeekLabel', 'requestedDate'));
    }

    public function exportPDF(Request $request)
    {
        \Carbon\Carbon::setLocale('fr');
        $requestedDate = $request->input('week', now()->format('Y-m-d'));
        $startOfWeek = \Carbon\Carbon::parse($requestedDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereBetween('date_seance', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')]);
        
        $filterTitle = "Global";
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
            $filterTitle = "Groupe : " . Groupe::find($request->groupe_id)->code;
        } elseif ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
            $filterTitle = "Formateur : Mr/Mme " . Formateur::find($request->formateur_id)->nom;
        } elseif (auth()->user()->role === 'formateur') {
            $formateur = auth()->user()->formateur;
            if ($formateur) {
                $query->where('formateur_id', $formateur->id);
                $filterTitle = "Formateur : Mr/Mme " . $formateur->nom;
            }
        } elseif ($request->filled('salle_id')) {
            $query->where('salle_id', $request->salle_id);
            $filterTitle = "Salle : " . \App\Models\Salle::find($request->salle_id)->code;
        }

        $seances = $query->get();

        $timetable = [];
        $jours = ['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI'];
        $creneaux = [
            '08:30:00' => '08h30 - 11h00',
            '11:00:00' => '11h00 - 13h30',
            '13:30:00' => '13h30 - 16h00',
            '16:00:00' => '16h00 - 18h30'
        ];

        // Prepare empty grid
        foreach ($jours as $jour) {
            foreach ($creneaux as $debut => $label) {
                $timetable[$jour][$debut] = null;
            }
        }

        // Fill grid
        foreach ($seances as $seance) {
            $dayName = strtoupper($seance->date_seance->translatedFormat('l'));
            if (isset($timetable[$dayName])) {
                $timetable[$dayName][$seance->heure_debut] = $seance;
            }
        }

        $masseHoraire = $seances->count() * 2.5; // Each session is 2h30

        // Prepare logos for DOMPDF (Base64 is more reliable)
        $cmcLogoPath = public_path('CMC.png');
        $ofpptLogoPath = public_path('logo.png');
        
        $cmcLogo = file_exists($cmcLogoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($cmcLogoPath)) : null;
        $ofpptLogo = file_exists($ofpptLogoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($ofpptLogoPath)) : null;

        // Fix Arabic text for DOMPDF using Ar-PHP
        $arabic = new Arabic();
        $arabicHeadline = $arabic->utf8Glyphs("مكتب التكوين المهني و إنعاش الشغل");
        $arabicStamp = $arabic->utf8Glyphs("مدينة المهن والكفاءات - الرباط");

        $pdf = Pdf::loadView('admin.calendrier.export', [
            'timetable' => $timetable,
            'jours' => $jours,
            'creneaux' => $creneaux,
            'filterTitle' => $filterTitle,
            'startOfWeek' => $startOfWeek,
            'endOfWeek' => $endOfWeek,
            'cmcLogo' => $cmcLogo,
            'ofpptLogo' => $ofpptLogo,
            'masseHoraire' => $masseHoraire,
            'arabicHeadline' => $arabicHeadline,
            'arabicStamp' => $arabicStamp
        ])->setPaper('a4', 'landscape');

        $safeFilename = str_replace(['/', '\\'], '_', $filterTitle);
        $safeFilename = str_replace(' ', '_', $safeFilename);

        return $pdf->stream('Emploi_du_Temps_' . $safeFilename . '.pdf');
    }

    public function duplicateWeek(Request $request)
    {
        $sourceDate = $request->input('week');
        $startOfSourceWeek = \Carbon\Carbon::parse($sourceDate)->startOfWeek(\Carbon\Carbon::MONDAY);
        $endOfSourceWeek = $startOfSourceWeek->copy()->addDays(6);
        
        $query = Seance::whereBetween('date_seance', [$startOfSourceWeek->format('Y-m-d'), $endOfSourceWeek->format('Y-m-d')]);
        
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
