<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('demande_service_achats', function (Blueprint $table) {
            $table->id();
            $table->string('nom_fournisseur');
            $table->string('nom_produit');
            $table->string('quantite');
            $table->string('date_livraison');
            $table->string('montant');
            $table->string('commentaire');
            $table->foreignId('demande_id')->constrained('demandes')->onDelete('cascade');
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_service_achats');
        

    }
};
