<?php

namespace App\Http\Controllers;

use App\Models\GestionTrimestrielleDepense;
use Illuminate\Http\Request;

class GestionTrimestrielleDepenseController extends Controller
{
    // Liste des trimestres
    public function index()
    {
        $trimestres = GestionTrimestrielleDepense::select('trimestre', 'annee')
            ->distinct()
            ->orderBy('annee', 'desc')
            ->orderBy('trimestre', 'desc')
            ->get();
        
        return view('trimestres.depenses.index', compact('trimestres'));
    }

    // Sélection trimestre/année
    public function create()
    {
        return view('trimestres.depenses.create');
    }

    // Créer ou afficher un trimestre
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trimestre' => 'required|integer|between:1,4',
            'annee' => 'required|integer|min:2000',
        ]);

        return redirect()->route('trimestres.depenses.edit', [
            'trimestre' => $validated['trimestre'],
            'annee' => $validated['annee']
        ]);
    }

    // Afficher/Éditer un trimestre
    public function edit($trimestre, $annee)
    {
        $depenses = GestionTrimestrielleDepense::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->get();
        
        $mois = GestionTrimestrielleDepense::getMoisTrimestre($trimestre);
        
        return view('trimestres.depenses.edit', compact('depenses', 'trimestre', 'annee', 'mois'));
    }

    // Sauvegarder les données
    public function update(Request $request, $trimestre, $annee)
    {
        $request->validate([
            'lignes' => 'required|array',
        ]);

        // Supprimer les anciennes données
        GestionTrimestrielleDepense::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->delete();

        // Créer les nouvelles lignes
        foreach ($request->lignes as $ligne) {
            if (empty($ligne)) continue;
            
            // Format: "code|nom|prevision|mois1|mois2|mois3"
            $data = explode('|', $ligne);
            
            if (count($data) == 6) {
                GestionTrimestrielleDepense::create([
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

        return redirect()->route('trimestres.depenses.show', ['trimestre' => $trimestre, 'annee' => $annee])
            ->with('success', 'Données enregistrées');
    }

    // Afficher pour impression
    public function show($trimestre, $annee)
    {
        $depenses = GestionTrimestrielleDepense::where('trimestre', $trimestre)
            ->where('annee', $annee)
            ->get();
        
        $mois = GestionTrimestrielleDepense::getMoisTrimestre($trimestre);
        
        return view('trimestres.depenses.show', compact('depenses', 'trimestre', 'annee', 'mois'));
    }
}