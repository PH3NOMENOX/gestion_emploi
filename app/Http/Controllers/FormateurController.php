<?php

namespace App\Http\Controllers;

use App\Models\Formateur;
use Illuminate\Http\Request;

class FormateurController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::with('preferredSalle')->get();
        $salles = \App\Models\Salle::all();
        return view('admin.formateurs.index', compact('formateurs', 'salles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:formateurs,matricule',
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:formateurs,email',
            'telephone' => 'nullable',
            'specialite' => 'required',
            'salle_id' => 'nullable|exists:salles,id',
        ]);
        Formateur::create($validated);
        return redirect()->route('formateurs.index')->with('success', 'Formateur ajouté avec succès.');
    }

    public function update(Request $request, Formateur $formateur)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:formateurs,matricule,' . $formateur->id,
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:formateurs,email,' . $formateur->id,
            'telephone' => 'nullable',
            'specialite' => 'required',
            'salle_id' => 'nullable|exists:salles,id',
        ]);
        $formateur->update($validated);
        return redirect()->route('formateurs.index')->with('success', 'Formateur modifié avec succès.');
    }

    public function destroy(Formateur $formateur)
    {
        $formateur->delete();
        return redirect()->route('formateurs.index')->with('success', 'Formateur supprimé avec succès.');
    }
}
