<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bilan_mensuels', function (Blueprint $table) {
            $table->id();
            $table->integer('mois'); // 1 à 12
            $table->integer('annee'); // Ex: 2025
            $table->unique(['mois', 'annee']); // Un seul bilan par mois
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bilan_mensuels');
    }
};