<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clotures', function (Blueprint $table) {
            $table->string('rapport_pdf_path')->nullable()->after('cloture_pdf');
        });
    }

    public function down(): void
    {
        Schema::table('clotures', function (Blueprint $table) {
            $table->dropColumn('rapport_pdf_path');
        });
    }
};