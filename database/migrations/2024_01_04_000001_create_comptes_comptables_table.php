<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comptes_comptables', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // ex: 707, 601, 571
            $table->string('libelle'); // ex: "Ventes de marchandises"
            $table->string('classe', 1); // classe SYSCOHADA (1 à 8)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes_comptables');
    }
};
