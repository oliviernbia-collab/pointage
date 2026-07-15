<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->time('heure_debut_travail')->default('08:00:00');
            $table->time('heure_fin_travail')->default('17:00:00');
            $table->unsignedInteger('tolerance_retard_minutes')->default(10);
            $table->string('nom_entreprise')->default('SHINYGOLD-CI');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
