<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\ExamResult;
use App\Models\Announcement;
use App\Models\ExamAnswer;
use App\Models\ExamSession; // Import Paket Ujian
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class UserDashboard extends Component
{
    #[Layout('layouts.app')]
    #[Title('Dashboard Peserta')]

    public function render()
    {
        $userId = Auth::id();

        // 1. Ambil Paket Ujian Aktif
        $exams = ExamSession::where('is_active', true)->get();

        // 2. Ambil Riwayat
        $histories = ExamResult::with('examSession') // Eager load nama paket
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // 3. Pengumuman
        $announcements = Announcement::where('is_active', true)->latest()->get();

        // 4. Statistik (FIX SQL ERROR)
        $stats = ExamAnswer::query()
            ->join('questions', 'exam_answers.question_id', '=', 'questions.id')
            ->join('exam_results', 'exam_answers.exam_result_id', '=', 'exam_results.id') // JOIN WAJIB
            ->where('exam_results.user_id', $userId) // Filter User via Result
            ->selectRaw('questions.category, AVG(exam_answers.is_correct) * 100 as accuracy')
            ->groupBy('questions.category')
            ->pluck('accuracy', 'questions.category');

        if($stats->isEmpty()) {
            $categories = ['Kardiologi', 'Respirasi', 'Gastro', 'Neuro', 'Pediatri'];
            $dataScores = [0, 0, 0, 0, 0];
        } else {
            $categories = $stats->keys()->toArray();
            $dataScores = $stats->values()->map(fn($val) => round($val))->toArray();
        }

        return view('livewire.user.user-dashboard', [
            'exams' => $exams, // Kirim daftar ujian
            'histories' => $histories,
            'announcements' => $announcements,
            'chartCategories' => json_encode($categories),
            'chartScores' => json_encode($dataScores),
        ]);
    }
}