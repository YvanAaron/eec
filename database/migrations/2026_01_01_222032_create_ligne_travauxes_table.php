<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligne_travauxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gestion_travaux_id')->constrained()->onDelete('cascade');
            $table->date('date'); // Date complète (jour/mois/année)
            $table->string('libelle', 255); // Description
            $table->enum('type', ['entree', 'sortie']); // Type de ligne
            $table->decimal('montant', 15, 2); // Montant
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligne_travauxes');
    }
};