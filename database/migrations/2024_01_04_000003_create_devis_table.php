<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->date('date_devis');
            $table->date('date_validite');
            $table->enum('statut', ['en_attente', 'accepte', 'refuse', 'expire', 'converti'])->default('en_attente');
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('vendeur_id')->constrained('utilisateurs');
            $table->foreignId('commande_id')->nullable()->constrained('commandes'); // renseigné une fois converti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};
