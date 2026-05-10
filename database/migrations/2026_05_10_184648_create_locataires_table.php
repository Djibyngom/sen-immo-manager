<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locataires', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->nullable();
            $table->string('telephone', 30);
            $table->text('adresse')->nullable();
            $table->string('code_postal', 15)->nullable();
            $table->string('ville')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('profession')->nullable();
            $table->decimal('revenu_mensuel', 12, 2)->nullable();
            $table->string('garant_nom')->nullable();
            $table->string('garant_telephone', 30)->nullable();
            $table->string('piece_identite')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locataires');
    }
};
