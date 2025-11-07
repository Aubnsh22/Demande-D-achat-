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
       Schema::create('pdf_achats', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('demande_id');
    $table->string('pdf_path'); // chemin du fichier PDF
    $table->timestamps();

    $table->foreign('demande_id')->references('id')->on('demande_service_achats')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdf_achats');
    }
};
