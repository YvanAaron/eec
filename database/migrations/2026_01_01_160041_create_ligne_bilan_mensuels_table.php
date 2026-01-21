<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligne_bilan_mensuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bilan_mensuel_id')->constrained()->onDelete('cascade');
            $table->foreignId('poste_budgetaire_id')->constrained('poste_budgetaires')->onDelete('cascade');
            $table->date('date'); // Date de la transaction
            $table->decimal('montant', 15, 2); // Montant de la ligne
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligne_bilan_mensuels');
    }
};