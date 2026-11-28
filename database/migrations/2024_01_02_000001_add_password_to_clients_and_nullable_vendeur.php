<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Mot de passe optionnel : rempli seulement si le client crée un compte
            // pour commander en ligne lui-même (sinon la fiche reste gérée par le Vendeur).
            $table->string('mot_de_passe')->nullable()->after('email');
            $table->string('email')->nullable(false)->change();
        });

        Schema::table('commandes', function (Blueprint $table) {
            // Une commande passée directement par le client via l'espace en ligne
            // n'a pas de vendeur associé.
            $table->foreignId('vendeur_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('mot_de_passe');
        });

        Schema::table('commandes', function (Blueprint $table) {
            $table->foreignId('vendeur_id')->nullable(false)->change();
        });
    }
};
