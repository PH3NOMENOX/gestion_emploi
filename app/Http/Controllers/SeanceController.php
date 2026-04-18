<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Groupe;
use App\Models\Formateur;
use App\Models\Salle;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function index()
    {
        $seances = Seance::with(['groupe', 'formateur', 'salle'])->orderBy('date_seance')->orderBy('heure_debut')->get();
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
        ]);

        $times = explode('-', $request->creneau);
        $heure_debut = $times[0] . ':00';
        $heure_fin = $times[1] . ':00';

        // Constrainte 1: Un groupe ne peut pas avoir 2 séances sur le même créneau
        if (Seance::where('groupe_id', $request->groupe_id)
            ->where('date_seance', $request->date_seance)
            ->where('heure_debut', $heure_debut)
            ->exists()) {
            return back()->withErrors(['Ce groupe a déjà un formateur assigné à ce créneau.']);
        }

        // Constrainte 2: Un formateur ne peut pas enseigner 2 séances sur le même créneau
        if (Seance::where('formateur_id', $request->formateur_id)
            ->where('date_seance', $request->date_seance)
            ->where('heure_debut', $heure_debut)
            ->exists()) {
            return back()->withErrors(['Le formateur est déjà occupé avec un autre groupe à ce créneau.']);
        }

        // Constrainte 3: Une salle ne peut pas être utilisée pour 2 séances sur le même créneau
        if (Seance::where('salle_id', $request->salle_id)
            ->where('date_seance', $request->date_seance)
            ->where('heure_debut', $heure_debut)
            ->exists()) {
            return back()->withErrors(['La salle est déjà réservée à ce créneau.']);
        }

        // Constrainte 4: Limite mathématique 4 séances par jour par groupe
        $dailySessions = Seance::where('groupe_id', $request->groupe_id)
            ->where('date_seance', $request->date_seance)
            ->count();
        if ($dailySessions >= 4) {
            return back()->withErrors(['Le groupe a atteint la limite de 4 séances (10 heures) par jour.']);
        }

        Seance::create([
            'groupe_id' => $request->groupe_id,
            'formateur_id' => $request->formateur_id,
            'salle_id' => $request->salle_id,
            'date_seance' => $request->date_seance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin,
        ]);

        return redirect()->back()->with('success', 'Séance planifiée avec succès.');
    }

    public function update(Request $request, Seance $seance)
    {
        $request->validate([
            'groupe_id' => 'required|exists:groupes,id',
            'formateur_id' => 'required|exists:formateurs,id',
            'salle_id' => 'required|exists:salles,id',
            'date_seance' => 'required|date',
            'creneau' => 'required|string',
        ]);

        $times = explode('-', $request->creneau);
        $heure_debut = $times[0] . ':00';
        $heure_fin = $times[1] . ':00';

        if (Seance::where('id', '!=', $seance->id)->where('groupe_id', $request->groupe_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return back()->withErrors(['Ce groupe a déjà un formateur assigné pour la séance souhaitée.']);
        }

        if (Seance::where('id', '!=', $seance->id)->where('formateur_id', $request->formateur_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return back()->withErrors(['Le formateur est déjà occupé avec un autre groupe à ce créneau.']);
        }

        if (Seance::where('id', '!=', $seance->id)->where('salle_id', $request->salle_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return back()->withErrors(['La salle est déjà réservée à ce créneau.']);
        }

        $dailySessions = Seance::where('id', '!=', $seance->id)->where('groupe_id', $request->groupe_id)->where('date_seance', $request->date_seance)->count();
        if ($dailySessions >= 4) {
            return back()->withErrors(['Le groupe a atteint la limite de 4 séances (10 heures) par jour.']);
        }

        $seance->update([
            'groupe_id' => $request->groupe_id,
            'formateur_id' => $request->formateur_id,
            'salle_id' => $request->salle_id,
            'date_seance' => $request->date_seance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin,
        ]);

        return redirect()->back()->with('success', 'Séance modifiée avec succès.');
    }

    public function destroy(Seance $seance)
    {
        $seance->delete();
        return redirect()->back()->with('success', 'Séance supprimée avec succès.');
    }

    public function ajaxMove(Request $request, Seance $seance)
    {
        $request->validate([
            'date_seance' => 'required|date',
            'heure_debut' => 'required',
        ]);

        $heure_debut = $request->heure_debut;
        // Calculate heure_fin based on the 4 fixed slots logic (2h30 duration)
        $slots = [
            '08:30:00' => '11:00:00',
            '11:00:00' => '13:30:00',
            '13:30:00' => '16:00:00',
            '16:00:00' => '18:30:00'
        ];
        
        $heure_fin = $slots[$heure_debut] ?? \Carbon\Carbon::parse($heure_debut)->addMinutes(150)->format('H:i:s');

        // Constraint checking (same as store/update)
        if (Seance::where('id', '!=', $seance->id)->where('groupe_id', $seance->groupe_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return response()->json(['error' => 'Le groupe a déjà une séance à ce créneau.'], 422);
        }

        if (Seance::where('id', '!=', $seance->id)->where('formateur_id', $seance->formateur_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return response()->json(['error' => 'Le formateur est déjà occupé à ce créneau.'], 422);
        }

        if (Seance::where('id', '!=', $seance->id)->where('salle_id', $seance->salle_id)->where('date_seance', $request->date_seance)->where('heure_debut', $heure_debut)->exists()) {
            return response()->json(['error' => 'La salle est déjà réservée à ce créneau.'], 422);
        }

        $dailySessions = Seance::where('id', '!=', $seance->id)->where('groupe_id', $seance->groupe_id)->where('date_seance', $request->date_seance)->count();
        if ($dailySessions >= 4) {
            return response()->json(['error' => 'Le groupe a déjà 4 séances sur cette journée.'], 422);
        }

        $seance->update([
            'date_seance' => $request->date_seance,
            'heure_debut' => $heure_debut,
            'heure_fin' => $heure_fin
        ]);

        return response()->json(['success' => 'Séance déplacée avec succès !']);
    }
}
