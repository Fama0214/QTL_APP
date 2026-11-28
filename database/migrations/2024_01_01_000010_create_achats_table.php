<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('achats', function (Blueprint $table) {
            $table->id();
            $table->date('date_achat');
            $table->string('statut')->default('receptionne');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs');
            $table->foreignId('gerant_id')->constrained('utilisateurs');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achats');
    }
};
