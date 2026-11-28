<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->enum('mode_paiement', ['especes', 'cheque', 'virement', 'mobile_money'])
                ->nullable()
                ->after('etat');
            $table->string('adresse_livraison')->nullable()->after('mode_paiement');
            $table->string('telephone_livraison')->nullable()->after('adresse_livraison');
        });
    }

    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn(['mode_paiement', 'adresse_livraison', 'telephone_livraison']);
        });
    }
};
