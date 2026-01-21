<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gestion_trimestrielle_recettes', function (Blueprint $table) {
            $table->id();
            $table->integer('trimestre'); // 1, 2, 3, 4
            $table->integer('annee'); // Ex: 2025
            $table->string('code', 20); // Code de la recette
            $table->string('nom', 255); // Nom de la recette
            $table->decimal('prevision', 15, 2); // Montant prévu
            $table->decimal('mois_1', 15, 2)->default(0); // Réalisé mois 1
            $table->decimal('mois_2', 15, 2)->default(0); // Réalisé mois 2
            $table->decimal('mois_3', 15, 2)->default(0); // Réalisé mois 3
            $table->timestamps();
            
            $table->unique(['trimestre', 'annee', 'code']); // Un code unique par trimestre
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gestion_trimestrielle_recettes');
    }
};