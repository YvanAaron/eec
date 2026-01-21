<?php

namespace App\Http\Controllers;

use App\Models\PosteBudgetaire;
use Illuminate\Http\Request;

class PosteBudgetaireController extends Controller
{
    // Afficher la liste des postes
    public function index()
    {
        $postes = PosteBudgetaire::orderBy('code')->get();
        return view('postes.index', compact('postes'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('postes.create');
    }

    // Enregistrer un nouveau poste
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:poste_budgetaires,code',
            'libelle' => 'required|string|max:255',
            'type' => 'required|in:depense,recette',
        ], [
            'code.required' => 'Le code est obligatoire',
            'code.unique' => 'Ce code existe déjà',
            'libelle.required' => 'Le libellé est obligatoire',
            'type.required' => 'Le type est obligatoire',
        ]);

        PosteBudgetaire::create($validated);

        return redirect()->route('postes.index')
            ->with('success', 'Poste budgétaire créé avec succès');
    }

    // Afficher le formulaire d'édition
    public function edit(PosteBudgetaire $poste)
    {
        return view('postes.edit', compact('poste'));
    }

    // Mettre à jour un poste
    public function update(Request $request, PosteBudgetaire $poste)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:poste_budgetaires,code,' . $poste->id,
            'libelle' => 'required|string|max:255',
            'type' => 'required|in:depense,recette',
            'actif' => 'boolean',
        ]);

        $poste->update($validated);

        return redirect()->route('postes.index')
            ->with('success', 'Poste budgétaire modifié avec succès');
    }

    // Supprimer un poste
    public function destroy(PosteBudgetaire $poste)
    {
        $poste->delete();

        return redirect()->route('postes.index')
            ->with('success', 'Poste budgétaire supprimé avec succès');
    }
}