<?php

namespace App\Http\Controllers;

use App\Models\BilanMensuel;
use App\Models\LigneBilanMensuel;
use App\Models\PosteBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyntheseAnnuelleController extends Controller
{
    // Sélection de l'année
    public function index()
    {
        $annees = BilanMensuel::select('annee')
            ->distinct()
            ->orderBy('annee', 'desc')
            ->pluck('annee');
        
        return view('synthese.index', compact('annees'));
    }

    // Afficher la synthèse d'une année
    public function show($annee)
    {
        // Récupérer tous les bilans de l'année
        $bilans = BilanMensuel::where('annee', $annee)->get();
        
        if ($bilans->isEmpty()) {
            return redirect()->route('synthese.index')
                ->with('error', 'Aucun bilan pour l\'année ' . $annee);
        }

        // Synthèse des DÉPENSES par poste
        $syntheseDepenses = LigneBilanMensuel::whereHas('bilanMensuel', function($q) use ($annee) {
                $q->where('annee', $annee);
            })
            ->whereHas('posteBudgetaire', function($q) {
                $q->where('type', 'depense');
            })
            ->with('posteBudgetaire')
            ->select('poste_budgetaire_id', DB::raw('SUM(montant) as total'))
            ->groupBy('poste_budgetaire_id')
            ->get();

        // Synthèse des RECETTES par poste
        $syntheseRecettes = LigneBilanMensuel::whereHas('bilanMensuel', function($q) use ($annee) {
                $q->where('annee', $annee);
            })
            ->whereHas('posteBudgetaire', function($q) {
                $q->where('type', 'recette');
            })
            ->with('posteBudgetaire')
            ->select('poste_budgetaire_id', DB::raw('SUM(montant) as total'))
            ->groupBy('poste_budgetaire_id')
            ->get();

        // Calculer les totaux
        $totalDepenses = $syntheseDepenses->sum('total');
        $totalRecettes = $syntheseRecettes->sum('total');
        $solde = $totalRecettes - $totalDepenses;

        return view('synthese.show', compact(
            'annee',
            'syntheseDepenses',
            'syntheseRecettes',
            'totalDepenses',
            'totalRecettes',
            'solde'
        ));
    }
}