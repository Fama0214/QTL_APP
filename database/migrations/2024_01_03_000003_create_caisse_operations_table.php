<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('caisse_operations', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['encaissement', 'decaissement']);
            $table->decimal('montant', 12, 2);
            $table->string('motif');
            $table->string('reference_type')->nullable(); // Facture, Achat, Charge
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs');
            $table->date('date_operation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caisse_operations');
    }
};
