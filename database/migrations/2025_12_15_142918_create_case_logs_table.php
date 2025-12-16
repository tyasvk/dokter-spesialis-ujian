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
    Schema::create('case_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->date('case_date'); // Tanggal Kasus
        $table->string('patient_initials'); // Inisial Pasien (Privasi)
        $table->string('mr_number'); // No. Rekam Medis
        $table->string('diagnosis'); // Diagnosa
        $table->string('procedure'); // Tindakan
        $table->enum('role', ['Operator', 'Asisten', 'Observer']); // Peran Dokter
        $table->string('supervisor'); // Nama Dokter Konsulen/Supervisor
        $table->text('notes')->nullable(); // Catatan tambahan
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_logs');
    }
};
