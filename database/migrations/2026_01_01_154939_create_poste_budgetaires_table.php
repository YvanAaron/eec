<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poste_budgetaires', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // Ex: D001, R001
            $table->string('libelle', 255); // Ex: Salaire pasteur, Dîmes
            $table->enum('type', ['depense', 'recette']); // Type du poste
            $table->boolean('actif')->default(true); // Pour désactiver sans supprimer
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poste_budgetaires');
    }
};