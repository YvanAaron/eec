<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneBilanMensuel extends Model
{
    use HasFactory;

    protected $fillable = [
        'bilan_mensuel_id',
        'poste_budgetaire_id',
        'date',
        'montant'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relation : une ligne appartient à un bilan
    public function bilanMensuel()
    {
        return $this->belongsTo(BilanMensuel::class);
    }

    // Relation : une ligne référence un poste budgétaire
    public function posteBudgetaire()
    {
        return $this->belongsTo(PosteBudgetaire::class);
    }
}