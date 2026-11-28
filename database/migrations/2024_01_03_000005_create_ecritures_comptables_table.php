<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ecritures_comptables', function (Blueprint $table) {
            $table->id();
            $table->date('date_ecriture');
            $table->string('libelle');
            $table->string('compte_debit');
            $table->string('compte_credit');
            $table->decimal('montant', 12, 2);
            $table->string('reference_type')->nullable(); // Facture, Achat, Charge, CaisseOperation
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecritures_comptables');
    }
};
