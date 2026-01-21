<?php

namespace App\Http\Controllers;

use App\Models\BilanMensuel;
use App\Models\PosteBudgetaire;
use Illuminate\Http\Request;

class BilanMensuelController extends Controller
{
    // Liste des bilans
    public function index()
    {
        $bilans = BilanMensuel::orderBy('annee', 'desc')->orderBy('mois', 'desc')->get();
        return view('bilans.index', compact('bilans'));
    }

    // Formulaire de sélection mois/année
    public function create()
    {
        return view('bilans.create');
    }

    // Vérifier si le bilan existe, sinon le créer et afficher le formulaire
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mois' => 'required|integer|between:1,12',
            'annee' => 'required|integer|min:2000',
        ]);

        // Vérifier si le bilan existe déjà
        $bilan = BilanMensuel::where('mois', $validated['mois'])
                             ->where('annee', $validated['annee'])
                             ->first();

        if ($bilan) {
            return redirect()->route('bilans.edit', $bilan);
        }

        // Créer le nouveau bilan
        $bilan = BilanMensuel::create($validated);

        return redirect()->route('bilans.edit', $bilan)
            ->with('success', 'Nouveau bilan créé');
    }

    // Afficher et éditer un bilan
    public function edit(BilanMensuel $bilan)
    {
        $bilan->load(['lignes.posteBudgetaire']);
        $postes = PosteBudgetaire::actif()->orderBy('code')->get();
        
        return view('bilans.edit', compact('bilan', 'postes'));
    }

    // Sauvegarder les lignes du bilan
    public function update(Request $request, BilanMensuel $bilan)
    {
        $request->validate([
            'lignes' => 'required|array',
        ]);

        // Supprimer les anciennes lignes
        $bilan->lignes()->delete();

        // Créer les nouvelles lignes
        foreach ($request->lignes as $ligne) {
            if (empty($ligne)) continue;
            
            // Format: "poste_id|date|montant"
            list($posteId, $date, $montant) = explode('|', $ligne);
            
            if ($montant > 0) {
                $bilan->lignes()->create([
                    'poste_budgetaire_id' => $posteId,
                    'date' => $date,
                    'montant' => $montant
                ]);
            }
        }

        return redirect()->route('bilans.show', $bilan)
            ->with('success', 'Bilan enregistré avec succès');
    }

    // Afficher le bilan (pour impression)
    public function show(BilanMensuel $bilan)
    {
        $bilan->load(['lignes.posteBudgetaire']);
        return view('bilans.show', compact('bilan'));
    }

    // Supprimer un bilan
    public function destroy(BilanMensuel $bilan)
    {
        $bilan->delete();
        return redirect()->route('bilans.index')
            ->with('success', 'Bilan supprimé');
    }
}