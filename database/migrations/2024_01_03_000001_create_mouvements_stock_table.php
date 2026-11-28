<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits');
            $table->enum('type', ['entree', 'sortie', 'ajustement']);
            $table->integer('quantite');
            $table->string('motif'); // achat, vente, ajustement_manuel, retour
            $table->string('reference_type')->nullable(); // Achat, Commande
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs');
            $table->timestamp('date_mouvement')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
