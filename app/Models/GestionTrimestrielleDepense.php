<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GestionTrimestrielleDepense extends Model
{
    use HasFactory;

    protected $fillable = [
        'trimestre',
        'annee',
        'code',
        'nom',
        'prevision',
        'mois_1',
        'mois_2',
        'mois_3'
    ];

    // Calculer le total réalisé
    public function totalRealise()
    {
        return $this->mois_1 + $this->mois_2 + $this->mois_3;
    }

    // Calculer le pourcentage d'utilisation
    public function pourcentage()
    {
        if ($this->prevision == 0) return 0;
        return ($this->totalRealise() / $this->prevision) * 100;
    }

    // Obtenir les mois du trimestre
    public static function getMoisTrimestre($trimestre)
    {
        $mois = [
            1 => ['Janvier', 'Février', 'Mars'],
            2 => ['Avril', 'Mai', 'Juin'],
            3 => ['Juillet', 'Août', 'Septembre'],
            4 => ['Octobre', 'Novembre', 'Décembre']
        ];
        return $mois[$trimestre] ?? [];
    }
}