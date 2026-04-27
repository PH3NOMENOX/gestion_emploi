<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Groupe;
use App\Models\Formateur;
use App\Models\Salle;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    /** Conflit / règle métier : JSON si requête calendrier AJAX, sinon redirection avec erreurs. */
    private function rejectSeanceMutation(Request $request, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()
            && $request->boolean('from_calendrier')
            && auth()->user()?->role === 'admin') {
            return response()->json(['message' => $message, 'error' => $message], 422);
        }

        return back()->withErrors([$message]);
    }

    /** Données pour carte calendrier + modale (aligné sur resources/views/admin/calendrier/index.blade.php). */
    private function calendarSeancePayload(Seance $seance): array
    {
        $seance->loadMissing('groupe', 'formateur', 'salle');

        Carbon::setLocale('fr');

        $debut = Seance::canonicalSlotHeureDebut($seance->heure_debut);
        $creneaux = [
            '08:30:00' => '08h30 - 11h00',
            '11:00:00' => '11h00 - 13h30',
            '13:30:00' => '13h30 - 16h00',
            '16:00:00' => '16h00 - 18h30',
        ];
        $creneauLabel = $creneaux[$debut] ?? $debut;
        $jourLabel = ucfirst($seance->date_seance->translatedFormat('l d M'));

        $prenom = (string) $seance->formateur->prenom;
        $nom = (string) $seance->formateur->nom;

        return [
            'id' => $seance->id,
            'groupe_code' => $seance->groupe->code,
            'formateur_label' => trim($prenom.' '.$nom),
            'formateur_nom' => $nom,
            'formateur_initials' => mb_substr($prenom, 0, 1).mb_substr($nom, 0, 1),
            'salle_code' => $seance->salle->code,
            'date_seance' => $seance->date_seance->format('Y-m-d'),
            'heure_debut' => $debut,
            'jour_label' => $jourLabel,
            'creneau_label' => $creneauLabel,
        ];
    }

    public function index()
    {
        $seances = Seance::with(['groupe', 'formateur', 'salle'])
            ->orderByDesc('date_seance')
            ->orderByDesc('heure_debut')
            ->get();
        $groupes = Groupe::all();
        $formateurs = Formateur::all();
        $salles = Salle::all();
        return view('admin.seances.index', compact('seances', 'groupes', 'formateurs', 'salles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'groupe_id' => 'required|exists:groupes,id',
            'formateur_id' => 'required|exists:formateurs,id',
            'salle_id' => 'required|exists:salles,id',
            'date_seance' => 'required|date',
            'creneau' => 'required|string',
            'from_calendrier' => 'nullable|boolean',
            'cal_filiere_id' => 'nullable|integer|exists:filieres,id',
            'cal_groupe_id' => 'nullable|integer|exists:groupes,id',
            'cal_formateur_id' => 'nullable|integer|exists:formateurs,id',
        ]);

        $times = explode('-', $request->creneau);
        if (count($times) < 2) {
            return $this->rejectSeanceMutation($request, 'Créneau invalide.');
        }

        $dateSeance = Carbon::parse($request->date_seance)->toDateString();
        $heure_debut = Seance::canonicalSlotHeureDebut($times[0].':00');
        $heure_fin = Seance::heureFinForSlotDebut($heure_debut);

        // Constrainte 1: Un groupe ne peut pas avoir 2 séances sur le même créneau
        if (Seance::where('groupe_id', $request->groupe_id)
            ->whereDate('date_seance', $dateSeance)
            ->where('heure_debut', $heure_debut)
            ->exists()) {
            return $this->rejectSeanceMutation($request, 'Ce groupe a déjà un formateur assigné à ce créneau.');
        }

        // Constrainte 2: Un formateur ne peut pas enseigner 2 séances sur le même créneau
        if (Seance::where('formateur_id', $request->formateur_id)
            ->whereDate('date_seance', $dateSeance)
            ->where('heure_debut', $heure_debut)
            ->exists()) {
            return $this->rejectSeanceMutation($request, 'Le formateur est déjà occupé avec un autre groupe à ce créneau.');
        }

        // Constrainte 3: une seule séance par salle et par créneau (même jour, même slot)
        if (Seance::salleOccupeePourCreneau((int) $request->salle_id, $dateSeance, $heure_debut)) {
            return $this->rejectSeanceMutation($request, 'Cette salle est déjà utilisée pour une autre séance sur ce créneau.');
        }

        // Constrainte 4: Limite mathématique 4 séances par jour par groupe
        $dailySessions = Seance::where('groupe_id', $request->groupe_id)
            ->whereDate('date_seance', $dateSeance)
            ->count();
        if ($dailySessions >= 4) {
            return $this->rejectSeanceMutation($request, 'Le groupe a atteint la limite de 4 séances (10 heures) par jour.');
        }

        $seance = Seance::create([
            'groupe_id' => $request->groupe_id,
            'formateur_id' => $request->formateur_id,
            'salle_id' => $request->salle_id,
            'date_seance' => $dateSeance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin,
        ]);
        $seance->load('groupe', 'formateur', 'salle');

        if ($request->expectsJson()
            && $request->boolean('from_calendrier')
            && auth()->user()?->role === 'admin') {
            return response()->json([
                'success' => 'Séance planifiée avec succès.',
                'seance' => $this->calendarSeancePayload($seance),
            ]);
        }

        return $this->redirectAfterSeanceMutation($request, 'Séance planifiée avec succès.');
    }

    /**
     * Vérification AJAX : salle déjà réservée sur la date et le créneau choisis.
     */
    public function checkSalleOccupation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'salle_id' => 'required|exists:salles,id',
            'date_seance' => 'required|date',
            'creneau' => 'required|string',
            'except_seance_id' => 'nullable|integer|exists:seances,id',
        ]);

        $times = explode('-', $validated['creneau']);
        if (count($times) < 2) {
            return response()->json(['occupied' => false]);
        }

        $heure_debut = Seance::canonicalSlotHeureDebut($times[0].':00');
        $dateSeance = Carbon::parse($validated['date_seance'])->toDateString();

        $query = Seance::where('salle_id', $validated['salle_id'])
            ->whereDate('date_seance', $dateSeance)
            ->where('heure_debut', $heure_debut);

        if (! empty($validated['except_seance_id'])) {
            $query->where('id', '!=', $validated['except_seance_id']);
        }

        if (! $query->exists()) {
            return response()->json(['occupied' => false]);
        }

        $salle = Salle::find((int) $validated['salle_id']);
        $code = $salle?->code ?? '';

        return response()->json([
            'occupied' => true,
            'message' => $code !== ''
                ? "La salle « {$code} » est déjà occupée sur ce créneau (autre groupe / formateur)."
                : 'Cette salle est déjà réservée sur ce créneau.',
        ]);
    }

    public function update(Request $request, Seance $seance)
    {
        $request->validate([
            'groupe_id' => 'required|exists:groupes,id',
            'formateur_id' => 'required|exists:formateurs,id',
            'salle_id' => 'required|exists:salles,id',
            'date_seance' => 'required|date',
            'creneau' => 'required|string',
            'from_calendrier' => 'nullable|boolean',
            'cal_filiere_id' => 'nullable|integer|exists:filieres,id',
            'cal_groupe_id' => 'nullable|integer|exists:groupes,id',
            'cal_formateur_id' => 'nullable|integer|exists:formateurs,id',
        ]);

        $times = explode('-', $request->creneau);
        if (count($times) < 2) {
            return back()->withErrors(['Créneau invalide.']);
        }

        $dateSeance = Carbon::parse($request->date_seance)->toDateString();
        $heure_debut = Seance::canonicalSlotHeureDebut($times[0].':00');
        $heure_fin = Seance::heureFinForSlotDebut($heure_debut);

        if (Seance::where('id', '!=', $seance->id)->where('groupe_id', $request->groupe_id)->whereDate('date_seance', $dateSeance)->where('heure_debut', $heure_debut)->exists()) {
            return $this->rejectSeanceMutation($request, 'Ce groupe a déjà un formateur assigné pour la séance souhaitée.');
        }

        if (Seance::where('id', '!=', $seance->id)->where('formateur_id', $request->formateur_id)->whereDate('date_seance', $dateSeance)->where('heure_debut', $heure_debut)->exists()) {
            return $this->rejectSeanceMutation($request, 'Le formateur est déjà occupé avec un autre groupe à ce créneau.');
        }

        if (Seance::salleOccupeePourCreneau((int) $request->salle_id, $dateSeance, $heure_debut, $seance->id)) {
            return $this->rejectSeanceMutation($request, 'Cette salle est déjà utilisée pour une autre séance sur ce créneau.');
        }

        $dailySessions = Seance::where('id', '!=', $seance->id)->where('groupe_id', $request->groupe_id)->whereDate('date_seance', $dateSeance)->count();
        if ($dailySessions >= 4) {
            return $this->rejectSeanceMutation($request, 'Le groupe a atteint la limite de 4 séances (10 heures) par jour.');
        }

        $seance->update([
            'groupe_id' => $request->groupe_id,
            'formateur_id' => $request->formateur_id,
            'salle_id' => $request->salle_id,
            'date_seance' => $dateSeance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin,
        ]);

        if ($request->expectsJson()
            && $request->boolean('from_calendrier')
            && auth()->user()?->role === 'admin') {
            $seance->refresh();
            $seance->load('groupe', 'formateur', 'salle');

            return response()->json([
                'success' => 'Séance modifiée avec succès.',
                'seance' => $this->calendarSeancePayload($seance),
            ]);
        }

        return $this->redirectAfterSeanceMutation($request, 'Séance modifiée avec succès.');
    }

    /**
     * Après création / modification depuis le calendrier, ramener l’admin sur la semaine
     * qui contient la date de la séance (sinon redirect()->back() peut perdre ?week=…).
     */
    private function redirectAfterSeanceMutation(Request $request, string $successMessage): RedirectResponse
    {
        if ($request->boolean('from_calendrier') && auth()->user()?->role === 'admin') {
            $weekStart = Carbon::parse($request->date_seance)
                ->startOfWeek(Carbon::MONDAY)
                ->format('Y-m-d');

            $query = array_filter(
                [
                    'week' => $weekStart,
                    'filiere_id' => $request->input('cal_filiere_id'),
                    'groupe_id' => $request->input('cal_groupe_id'),
                    'formateur_id' => $request->input('cal_formateur_id'),
                ],
                fn ($v) => $v !== null && $v !== ''
            );

            return redirect()->route('calendrier.index', $query)->with('success', $successMessage);
        }

        return redirect()->back()->with('success', $successMessage);
    }

    public function destroy(Request $request, Seance $seance)
    {
        $id = $seance->id;
        $seance->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Séance supprimée avec succès.',
                'id' => $id,
            ]);
        }

        return redirect()->back()->with('success', 'Séance supprimée avec succès.');
    }

    public function ajaxMove(Request $request, Seance $seance)
    {
        $request->validate([
            'date_seance' => 'required|date',
            'heure_debut' => 'required',
        ]);

        $dateSeance = Carbon::parse($request->date_seance)->toDateString();

        // Aligner sur les clés de la grille (évite les séances « invisibles » si format légèrement différent)
        $heure_debut = Seance::canonicalSlotHeureDebut($request->heure_debut);
        // Calculate heure_fin based on the 4 fixed slots logic (2h30 duration)
        $slots = [
            '08:30:00' => '11:00:00',
            '11:00:00' => '13:30:00',
            '13:30:00' => '16:00:00',
            '16:00:00' => '18:30:00'
        ];

        $heure_fin = $slots[$heure_debut] ?? Carbon::parse($heure_debut)->addMinutes(150)->format('H:i:s');

        // Constraint checking (same as store/update)
        if (Seance::where('id', '!=', $seance->id)->where('groupe_id', $seance->groupe_id)->where('date_seance', $dateSeance)->where('heure_debut', $heure_debut)->exists()) {
            return response()->json(['error' => 'Le groupe a déjà une séance à ce créneau.'], 422);
        }

        if (Seance::where('id', '!=', $seance->id)->where('formateur_id', $seance->formateur_id)->where('date_seance', $dateSeance)->where('heure_debut', $heure_debut)->exists()) {
            return response()->json(['error' => 'Le formateur est déjà occupé à ce créneau.'], 422);
        }

        if (Seance::salleOccupeePourCreneau((int) $seance->salle_id, $dateSeance, $heure_debut, $seance->id)) {
            return response()->json(['error' => 'Cette salle est déjà utilisée pour une autre séance sur ce créneau.'], 422);
        }

        $dailySessions = Seance::where('id', '!=', $seance->id)->where('groupe_id', $seance->groupe_id)->where('date_seance', $dateSeance)->count();
        if ($dailySessions >= 4) {
            return response()->json(['error' => 'Le groupe a déjà 4 séances sur cette journée.'], 422);
        }

        $seance->update([
            'date_seance' => $dateSeance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin
        ]);

        $seance->refresh();
        $seance->load('groupe', 'formateur', 'salle');

        return response()->json([
            'success' => 'Séance déplacée avec succès !',
            'seance' => $this->calendarSeancePayload($seance),
        ]);
    }
}
