<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExamTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Ujian Stase (Divisi)',
                'slug' => 'ujian-stase',
                'color' => 'blue',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tryout Nasional (Board)',
                'slug' => 'tryout-nasional',
                'color' => 'red',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ujian Semester',
                'slug' => 'ujian-semester',
                'color' => 'purple',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pre-Test & Post-Test',
                'slug' => 'pre-post-test',
                'color' => 'green',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ujian Kenaikan Jenjang',
                'slug' => 'kenaikan-jenjang',
                'color' => 'yellow',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Evaluasi Modul Dasar (MKDU)',
                'slug' => 'mkdu',
                'color' => 'gray',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('exam_types')->insert($types);
    }
}