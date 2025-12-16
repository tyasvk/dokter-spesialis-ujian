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
        // Kita pastikan kolom ini ada dan boleh null (atau default 0) agar tidak error
        if (!Schema::hasColumn('exam_results', 'total_questions')) {
            $table->integer('total_questions')->default(0);
        } else {
            $table->integer('total_questions')->default(0)->change();
        }
        
        if (!Schema::hasColumn('exam_results', 'correct_answers')) {
            $table->integer('correct_answers')->default(0);
        } else {
            $table->integer('correct_answers')->default(0)->change();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_results', function (Blueprint $table) {
            //
        });
    }
};
