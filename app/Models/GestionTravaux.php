<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GestionTravaux extends Model
{
    use HasFactory;

    protected $fillable = ['annee'];

    // Relation : une gestion a plusieurs lignes
    public function lignes()
    {
        return $this->hasMany(LigneTravaux::class);
    }

    // Récupérer les entrées
    public function entrees()
    {
        return $this->lignes()->where('type', 'entree');
    }

    // Récupérer les sorties
    public function sorties()
    {
        return $this->lignes()->where('type', 'sortie');
    }

    // Calculer le total des entrées
    public function totalEntrees()
    {
        return $this->entrees()->sum('montant');
    }

    // Calculer le total des sorties
    public function totalSorties()
    {
        return $this->sorties()->sum('montant');
    }

    // Calculer le solde (entrées - sorties)
    public function solde()
    {
        return $this->totalEntrees() - $this->totalSorties();
    }
}