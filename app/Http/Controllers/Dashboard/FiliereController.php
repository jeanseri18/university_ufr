<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Filiere;

class FiliereController extends Controller
{
    //
        public function index()
    {
        $filieres = Filiere::all();
        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'titre' => 'required|string|max:255',
            'domaine' => 'required|string|max:255',
            'mention' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'duree' => 'required|integer',
            'type_parcours' => 'required|string|max:255',
            'type_formation' => 'required|string|max:255',
            'objectifs' => 'required',
            'competences' => 'required',
            'debouches' => 'required',
            'admission' => 'required',
            'contenu_formation' => 'required',
            'controle_connaissances' => 'required',
            'poursuite_etudes' => 'required',
        ]);

        Filiere::create($validated);
        return redirect()->route('filieres.index')->with('success', 'Filière ajoutée avec succès.');
    }

    public function show($id)
    {
        $filiere = Filiere::findOrFail($id);
        return view('filieres.show', compact('filiere'));
    }

    public function edit($id)
    {
        $filiere = Filiere::findOrFail($id);
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'categorie' => 'required|string|max:255',
            'titre' => 'required|string|max:255',
            'domaine' => 'required|string|max:255',
            'mention' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'duree' => 'required|integer',
            'type_parcours' => 'required|string|max:255',
            'type_formation' => 'required|string|max:255',
            'objectifs' => 'required',
            'competences' => 'required',
            'debouches' => 'required',
            'admission' => 'required',
            'contenu_formation' => 'required',
            'controle_connaissances' => 'required',
            'poursuite_etudes' => 'required',
            // Validez les autres champs ici
        ]);

        $filiere = Filiere::findOrFail($id);
        $filiere->update($validated);

        return redirect()->route('filieres.index')->with('success', 'Filière mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $filiere = Filiere::findOrFail($id);
        $filiere->delete();

        return redirect()->route('filieres.index')->with('success', 'Filière supprimée avec succès.');
    }
}
