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
    Schema::create('exam_sessions', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Nama Ujian (misal: Tryout 1)
        $table->text('description')->nullable();
        $table->integer('duration')->default(60); // Durasi dalam menit
        $table->dateTime('start_time')->nullable(); // Opsional: jika ujian terjadwal
        $table->dateTime('end_time')->nullable();   // Opsional
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_sessions');
    }
};
