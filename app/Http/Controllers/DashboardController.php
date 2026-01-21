<?php

namespace App\Http\Controllers;

use App\Models\BilanMensuel;
use App\Models\GestionTravaux;
use App\Models\PosteBudgetaire;
use App\Models\LigneBilanMensuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $anneeActuelle = date('Y');
        $moisActuel = date('n');

        // Statistiques globales
        $stats = [
            'total_postes' => PosteBudgetaire::count(),
            'postes_actifs' => PosteBudgetaire::where('actif', true)->count(),
            'bilans_annee' => BilanMensuel::where('annee', $anneeActuelle)->count(),
            'annees_travaux' => GestionTravaux::count(),
        ];

        // Bilan du mois actuel
        $bilanMoisActuel = BilanMensuel::where('annee', $anneeActuelle)
            ->where('mois', $moisActuel)
            ->first();

        $bilanStats = null;
        if ($bilanMoisActuel) {
            $bilanStats = [
                'recettes' => $bilanMoisActuel->totalRecettes(),
                'depenses' => $bilanMoisActuel->totalDepenses(),
                'solde' => $bilanMoisActuel->solde(),
            ];
        }

        // Évolution sur 6 mois
        $sixDerniersMois = BilanMensuel::where('annee', $anneeActuelle)
            ->orWhere(function($q) use ($anneeActuelle) {
                $q->where('annee', $anneeActuelle - 1)
                  ->where('mois', '>', 6);
            })
            ->orderBy('annee')
            ->orderBy('mois')
            ->take(6)
            ->get();

        $evolutionMois = [];
        foreach ($sixDerniersMois as $bilan) {
            $evolutionMois[] = [
                'mois' => $bilan->mois,
                'annee' => $bilan->annee,
                'nom' => \DateTime::createFromFormat('!m', $bilan->mois)->format('M'),
                'recettes' => $bilan->totalRecettes(),
                'depenses' => $bilan->totalDepenses(),
            ];
        }

        // Top 5 dépenses de l'année
        $topDepenses = LigneBilanMensuel::whereHas('bilanMensuel', function($q) use ($anneeActuelle) {
                $q->where('annee', $anneeActuelle);
            })
            ->whereHas('posteBudgetaire', function($q) {
                $q->where('type', 'depense');
            })
            ->with('posteBudgetaire')
            ->select('poste_budgetaire_id', DB::raw('SUM(montant) as total'))
            ->groupBy('poste_budgetaire_id')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // Top 5 recettes de l'année
        $topRecettes = LigneBilanMensuel::whereHas('bilanMensuel', function($q) use ($anneeActuelle) {
                $q->where('annee', $anneeActuelle);
            })
            ->whereHas('posteBudgetaire', function($q) {
                $q->where('type', 'recette');
            })
            ->with('posteBudgetaire')
            ->select('poste_budgetaire_id', DB::raw('SUM(montant) as total'))
            ->groupBy('poste_budgetaire_id')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // Statistiques travaux année actuelle
        $travauxActuel = GestionTravaux::where('annee', $anneeActuelle)->first();
        $travauxStats = null;
        if ($travauxActuel) {
            $travauxStats = [
                'entrees' => $travauxActuel->totalEntrees(),
                'sorties' => $travauxActuel->totalSorties(),
                'solde' => $travauxActuel->solde(),
            ];
        }

        return view('dashboard', compact(
            'stats',
            'bilanStats',
            'evolutionMois',
            'topDepenses',
            'topRecettes',
            'travauxStats',
            'anneeActuelle',
            'moisActuel'
        ));
    }
}