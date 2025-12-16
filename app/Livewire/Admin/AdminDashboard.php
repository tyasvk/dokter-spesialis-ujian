<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Question;
use App\Models\ExamSession;
use App\Models\CaseLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class AdminDashboard extends Component
{
    #[Layout('layouts.app')]
    #[Title('Admin Dashboard')]

    public function render()
    {
        // 1. Statistik Utama
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'questions' => Question::count(),
            'active_exams' => ExamSession::where('is_active', true)->count(),
            'pending_logs' => CaseLog::where('status', 'pending')->count(),
        ];

        // 2. Logbook Terbaru (Butuh Verifikasi)
        $recentLogs = CaseLog::with('user')
            ->where('status', 'pending')
            ->latest('created_at')
            ->take(5)
            ->get();

        // 3. Ujian yang sedang aktif
        $activeExams = ExamSession::where('is_active', true)->latest()->take(3)->get();

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'recentLogs' => $recentLogs,
            'activeExams' => $activeExams
        ]);
    }
}