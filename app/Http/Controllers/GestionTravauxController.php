<?php

namespace App\Http\Controllers;

use App\Models\GestionTravaux;
use Illuminate\Http\Request;

class GestionTravauxController extends Controller
{
    // Liste des années
    public function index()
    {
        $travaux = GestionTravaux::orderBy('annee', 'desc')->get();
        return view('travaux.index', compact('travaux'));
    }

    // Formulaire de sélection de l'année
    public function create()
    {
        return view('travaux.create');
    }

    // Vérifier si l'année existe, sinon créer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'annee' => 'required|integer|min:2000',
        ]);

        // Vérifier si existe déjà
        $travaux = GestionTravaux::where('annee', $validated['annee'])->first();

        if ($travaux) {
            return redirect()->route('travaux.edit', $travaux);
        }

        // Créer nouvelle gestion
        $travaux = GestionTravaux::create($validated);

        return redirect()->route('travaux.edit', $travaux)
            ->with('success', 'Nouvelle gestion de travaux créée');
    }

    // Afficher et éditer une gestion
    public function edit(GestionTravaux $travaux)
    {
        $travaux->load('lignes');
        return view('travaux.edit', compact('travaux'));
    }

    // Sauvegarder les lignes
    public function update(Request $request, GestionTravaux $travaux)
    {
        $request->validate([
            'lignes' => 'required|array',
        ]);

        // Supprimer les anciennes lignes
        $travaux->lignes()->delete();

        // Créer les nouvelles lignes
        foreach ($request->lignes as $ligne) {
            if (empty($ligne)) continue;
            
            // Format: "type|date|libelle|montant"
            $data = explode('|', $ligne);
            
            if (count($data) == 4 && $data[3] > 0) {
                $travaux->lignes()->create([
                    'type' => $data[0],
                    'date' => $data[1],
                    'libelle' => $data[2],
                    'montant' => $data[3],
                ]);
            }
        }

        return redirect()->route('travaux.show', $travaux)
            ->with('success', 'Données enregistrées');
    }

    // Afficher pour impression
    public function show(GestionTravaux $travaux)
    {
        $travaux->load('lignes');
        return view('travaux.show', compact('travaux'));
    }

    // Supprimer
    public function destroy(GestionTravaux $travaux)
    {
        $travaux->delete();
        return redirect()->route('travaux.index')
            ->with('success', 'Gestion supprimée');
    }
}