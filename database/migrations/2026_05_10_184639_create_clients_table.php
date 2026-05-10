<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['particulier', 'professionnel'])->default('particulier');
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('societe')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone', 30);
            $table->text('adresse')->nullable();
            $table->string('code_postal', 15)->nullable();
            $table->string('ville')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
