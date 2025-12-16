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
    // Tambah ke tabel Soal
    Schema::table('questions', function (Blueprint $table) {
        $table->foreignId('exam_session_id')->nullable()->constrained()->cascadeOnDelete();
    });

    // Tambah ke tabel Hasil
    Schema::table('exam_results', function (Blueprint $table) {
        $table->foreignId('exam_session_id')->nullable()->constrained()->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
