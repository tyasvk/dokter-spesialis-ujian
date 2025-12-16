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
    Schema::create('exam_answers', function (Blueprint $table) {
        $table->id();
        // Hubungkan ke hasil ujian induk
        $table->foreignId('exam_result_id')->constrained()->cascadeOnDelete();
        // Hubungkan ke soal
        $table->foreignId('question_id')->constrained();
        // Apa jawaban user (a, b, c, d)
        $table->string('user_answer')->nullable();
        // Apakah benar? (boolean)
        $table->boolean('is_correct')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_answers');
    }
};
