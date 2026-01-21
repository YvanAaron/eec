<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneTravaux extends Model
{
    use HasFactory;

    protected $fillable = [
        'gestion_travaux_id',
        'date',
        'libelle',
        'type',
        'montant'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relation : une ligne appartient à une gestion
    public function gestionTravaux()
    {
        return $this->belongsTo(GestionTravaux::class);
    }
}