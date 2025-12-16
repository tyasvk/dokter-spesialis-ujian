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
    Schema::table('exam_results', function (Blueprint $table) {
        // Ubah kolom score agar boleh kosong (null)
        $table->float('score')->nullable()->change(); 
    });
}

public function down(): void
{
    Schema::table('exam_results', function (Blueprint $table) {
        $table->float('score')->nullable(false)->change();
    });
}
};
