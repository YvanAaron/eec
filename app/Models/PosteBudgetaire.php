<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosteBudgetaire extends Model
{
    use HasFactory;

    // Nom de la table (important car Laravel cherche 'poste_budgetaires' par défaut)
    protected $table = 'poste_budgetaires';

    protected $fillable = [
        'code',
        'libelle',
        'type',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    // Scope pour récupérer uniquement les postes actifs
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Scope pour récupérer les dépenses
    public function scopeDepenses($query)
    {
        return $query->where('type', 'depense');
    }

    // Scope pour récupérer les recettes
    public function scopeRecettes($query)
    {
        return $query->where('type', 'recette');
    }
}