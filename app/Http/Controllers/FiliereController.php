<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres = Filiere::with('parent')->latest()->get();
        $parents = Filiere::whereNull('parent_id')->get();
        return view('admin.filieres.index', compact('filieres', 'parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'niveau' => 'required|string',
            'parent_id' => 'nullable|exists:filieres,id',
        ]);

        Filiere::create($request->all());

        return redirect()->route('filieres.index')->with('success', 'Filière créée avec succès.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'niveau' => 'required|string',
            'parent_id' => 'nullable|exists:filieres,id',
        ]);

        $filiere->update($request->all());

        return redirect()->route('filieres.index')->with('success', 'Filière mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Filiere $filiere)
    {
        $filiere->delete();
        return redirect()->route('filieres.index')->with('success', 'Filière supprimée avec succès.');
    }
}
