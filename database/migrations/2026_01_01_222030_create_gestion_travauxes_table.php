<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gestion_travauxes', function (Blueprint $table) {
            $table->id();
            $table->integer('annee'); // Ex: 2025
            $table->unique('annee'); // Une seule gestion par année
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gestion_travauxes');
    }
};