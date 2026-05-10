<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contrats', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('bien_id')->constrained('biens')->cascadeOnDelete();
            $table->foreignId('locataire_id')->constrained('locataires')->cascadeOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['location', 'vente'])->default('location');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->decimal('montant', 14, 2);
            $table->enum('frequence_paiement', ['mensuel', 'trimestriel', 'semestriel', 'annuel'])->default('mensuel');
            $table->decimal('caution', 14, 2)->nullable();
            $table->decimal('honoraires', 14, 2)->nullable();
            $table->enum('etat', ['actif', 'resilie', 'expire', 'en_attente'])->default('actif');
            $table->text('conditions')->nullable();
            $table->string('document')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
