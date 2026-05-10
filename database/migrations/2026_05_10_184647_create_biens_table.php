<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->string('titre');
            $table->enum('type', ['appartement', 'maison', 'villa', 'bureau', 'local', 'terrain']);
            $table->enum('transaction', ['location', 'vente'])->default('location');
            $table->decimal('superficie', 10, 2);
            $table->unsignedTinyInteger('nombre_pieces')->nullable();
            $table->unsignedTinyInteger('nombre_chambres')->nullable();
            $table->unsignedTinyInteger('nombre_sdb')->nullable();
            $table->text('adresse');
            $table->string('code_postal', 15)->nullable();
            $table->string('ville');
            $table->decimal('prix', 14, 2);
            $table->enum('statut', ['disponible', 'reserve', 'loue', 'vendu', 'en_entretien'])->default('disponible');
            $table->text('description')->nullable();
            $table->string('image_principale')->nullable();
            $table->json('images')->nullable();
            $table->json('equipements')->nullable();
            $table->foreignId('proprietaire_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biens');
    }
};
