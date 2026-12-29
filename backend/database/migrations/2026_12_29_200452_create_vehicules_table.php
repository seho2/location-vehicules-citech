<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->string('marque');
            $table->string('modele');
            $table->string('immatriculation')->unique();
            $table->unsignedSmallInteger('annee');
            $table->enum('carburant', ['essence', 'diesel', 'hybride', 'electrique']);
            $table->enum('boite', ['manuelle', 'automatique']);
            $table->unsignedTinyInteger('nb_places');
            $table->decimal('prix_jour', 10, 2);
            $table->string('photo')->nullable();
            $table->enum('statut', ['disponible', 'loue', 'maintenance'])->default('disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};
