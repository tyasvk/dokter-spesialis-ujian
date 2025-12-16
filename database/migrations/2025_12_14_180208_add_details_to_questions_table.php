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
    Schema::table('questions', function (Blueprint $table) {
        $table->string('category')->after('id')->default('General'); // Kardiologi, Bedah, dll
        $table->string('image_path')->nullable()->after('question_text'); // Path gambar
        $table->text('discussion')->nullable(); // Pembahasan soal (tampil setelah ujian)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            //
        });
    }
};
