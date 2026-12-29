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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicule_id')->constrained('vehicules')->cascadeOnDelete();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('lieu_prise_en_charge');
            $table->unsignedInteger('nb_jours');
            $table->decimal('montant_total', 12, 2);
            $table->enum('statut', ['en_attente', 'validee', 'refusee', 'en_cours', 'terminee', 'annulee'])->default('en_attente');
            $table->text('motif_refus')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
