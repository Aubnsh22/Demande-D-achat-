<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('justificatifs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('demande_service_achat_id');
            $table->string('fichier'); // nom du fichier PDF
            $table->timestamps();

            $table->foreign('demande_service_achat_id')->references('id')->on('demande_service_achats')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('justificatifs');
    }
};
