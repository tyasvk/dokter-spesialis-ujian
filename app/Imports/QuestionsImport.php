<?php

namespace App\Imports;

use App\Models\Question;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class QuestionsImport implements ToModel, WithStartRow
{
    protected $examSessionId;

    // Kita terima ID Paket Ujian dari Livewire
    public function __construct($examSessionId)
    {
        $this->examSessionId = $examSessionId;
    }

    // Mulai baca dari baris ke-2 (Baris 1 dianggap Header)
    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        // Pastikan baris tidak kosong
        if (!isset($row[1])) {
            return null;
        }

        return new Question([
            'exam_session_id' => $this->examSessionId,
            'category'        => $row[0], // Kolom A
            'question_text'   => $row[1], // Kolom B
            'option_a'        => $row[2], // Kolom C
            'option_b'        => $row[3], // Kolom D
            'option_c'        => $row[4], // Kolom E
            'option_d'        => $row[5], // Kolom F
            'correct_answer'  => strtolower($row[6]), // Kolom G (a/b/c/d)
            'discussion'      => $row[7] ?? null,     // Kolom H
            'image_path'      => null,    // Import Excel tidak support gambar langsung
        ]);
    }
}