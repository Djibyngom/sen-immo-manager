<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('contrat_id')->constrained('contrats')->cascadeOnDelete();
            $table->decimal('montant', 14, 2);
            $table->date('date_paiement');
            $table->date('date_echeance')->nullable();
            $table->enum('methode', ['especes', 'carte', 'virement', 'cheque', 'mobile_money']);
            $table->enum('statut', ['paye', 'en_attente', 'en_retard', 'annule'])->default('paye');
            $table->string('periode')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
