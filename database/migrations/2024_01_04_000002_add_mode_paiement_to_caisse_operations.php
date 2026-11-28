<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('caisse_operations', function (Blueprint $table) {
            $table->enum('mode_paiement', ['especes', 'cheque', 'virement', 'mobile_money'])
                ->default('especes')
                ->after('motif');
        });
    }

    public function down(): void
    {
        Schema::table('caisse_operations', function (Blueprint $table) {
            $table->dropColumn('mode_paiement');
        });
    }
};
