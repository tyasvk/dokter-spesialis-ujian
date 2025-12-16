<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\ExamResult;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Leaderboard extends Component
{
    #[Layout('layouts.app')]
    #[Title('Peringkat Nasional')]

    public function render()
    {
        // Ambil semua hasil ujian, urutkan skor tertinggi
        // Lalu filter agar 1 user hanya muncul sekali (skor terbaiknya)
        $leaders = ExamResult::with('user')
            ->orderBy('score', 'desc')
            ->orderBy('created_at', 'asc') // Tie-breaker: Siapa cepat dia dapat
            ->get()
            ->unique('user_id')
            ->take(10); // Ambil Top 10

        // Cek Peringkat User yang sedang login
        $myRank = $leaders->search(function ($result) {
            return $result->user_id === auth()->id();
        });

        // Search mengembalikan index (mulai dari 0), jadi tambah 1. Jika false berarti tidak masuk top 10.
        $myRank = $myRank !== false ? $myRank + 1 : '-';

        return view('livewire.user.leaderboard', [
            'leaders' => $leaders,
            'myRank' => $myRank
        ]);
    }
}