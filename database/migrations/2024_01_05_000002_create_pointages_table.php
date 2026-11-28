<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pointages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnel')->cascadeOnDelete();
            $table->date('date_pointage');
            $table->enum('statut', ['present', 'absent', 'retard'])->default('present');
            $table->time('heure_arrivee')->nullable();
            $table->foreignId('enregistre_par')->constrained('utilisateurs');
            $table->timestamps();
            $table->unique(['personnel_id', 'date_pointage']); // un seul pointage par employé et par jour
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};
