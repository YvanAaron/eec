<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BilanMensuel extends Model
{
    use HasFactory;

    protected $fillable = ['mois', 'annee'];

    // Relation : un bilan a plusieurs lignes
    public function lignes()
    {
        return $this->hasMany(LigneBilanMensuel::class);
    }

    // Récupérer les dépenses
    public function depenses()
    {
        return $this->lignes()->whereHas('posteBudgetaire', function($q) {
            $q->where('type', 'depense');
        });
    }

    // Récupérer les recettes
    public function recettes()
    {
        return $this->lignes()->whereHas('posteBudgetaire', function($q) {
            $q->where('type', 'recette');
        });
    }

    // Calculer le total des dépenses
    public function totalDepenses()
    {
        return $this->depenses()->sum('montant');
    }

    // Calculer le total des recettes
    public function totalRecettes()
    {
        return $this->recettes()->sum('montant');
    }

    // Calculer le solde (recettes - dépenses)
    public function solde()
    {
        return $this->totalRecettes() - $this->totalDepenses();
    }
}