<?php

namespace App\Http\Controllers;

use App\Models\GestionTrimestrielleRecette;
use Illuminate\Http\Request;

class GestionTrimestrielleRecetteController extends Controller
{
    // Liste des trimestres
    public function index()
    {
        $trimestres = GestionTrimestrielleRecette::select('trimestre', 'annee')
            ->distinct()
            ->orderBy('annee', 'desc')
            ->orderBy('trimestre', 'desc')
            ->get();
        
        return view('trimestres.recettes.index', compact('trimestres'));
    }

    // Sélection trimestre/année
    public function create()
    {
        return view('trimestres.recettes.create');
    }

    // Créer ou afficher un trimestre
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trimestre' => 'required|integer|between:1,4',
            'annee' => 'required|integer|min:2000',
        ]);

        return redirect()->route('trimestres.recettes.edit', [
            'trimestre' => $validated['trimestre'],
            'annee' => $validated['annee']
        ]);
    }

    // Afficher/Éditer un trimestre
    public function edit($trimestre, $annee)
    {
        $recettes = GestionTrimestrielleRecette::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->get();
        
        $mois = GestionTrimestrielleRecette::getMoisTrimestre($trimestre);
        
        return view('trimestres.recettes.edit', compact('recettes', 'trimestre', 'annee', 'mois'));
    }

    // Sauvegarder les données
    public function update(Request $request, $trimestre, $annee)
    {
        $request->validate([
            'lignes' => 'required|array',
        ]);

        // Supprimer les anciennes données
        GestionTrimestrielleRecette::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->delete();

        // Créer les nouvelles lignes
        foreach ($request->lignes as $ligne) {
            if (empty($ligne)) continue;
            
            // Format: "code|nom|prevision|mois1|mois2|mois3"
            $data = explode('|', $ligne);
            
            if (count($data) == 6) {
                GestionTrimestrielleRecette::create([
                    'trimestre' => $trimestre,
                    'annee' => $annee,
                    'code' => $data[0],
                    'nom' => $data[1],
                    'prevision' => $data[2],
                    'mois_1' => $data[3],
                    'mois_2' => $data[4],
                    'mois_3' => $data[5],
                ]);
            }
        }

        return redirect()->route('trimestres.recettes.show', ['trimestre' => $trimestre, 'annee' => $annee])
            ->with('success', 'Données enregistrées');
    }

    // Afficher pour impression
    public function show($trimestre, $annee)
    {
        $recettes = GestionTrimestrielleRecette::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->get();
        
        $mois = GestionTrimestrielleRecette::getMoisTrimestre($trimestre);
        
        return view('trimestres.recettes.show', compact('recettes', 'trimestre', 'annee', 'mois'));
    }
}