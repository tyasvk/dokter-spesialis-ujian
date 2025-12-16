<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\ExamAnswer;
use App\Models\ExamResult;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ExamPage extends Component
{
    #[Layout('layouts.app')]
    #[Title('Sedang Ujian')]

    public $examSessionId;
    public $examResultId; // ID Riwayat Ujian saat ini
    
    // Data Soal & Navigasi
    public $questions = [];
    public $totalQuestions = 0;
    public $currentQuestionIndex = 0;
    public $currentQuestion;
    
    // State Jawaban User (Key: question_id, Value: answer option 'a','b','c','d')
    public $answers = [];
    
    // State Timer
    public $endTime;  // Timestamp waktu selesai

    public function mount($id)
    {
        $this->examSessionId = $id;
        $user = Auth::user();

        // 1. Load Paket Ujian beserta Soal
        $session = ExamSession::with('questions')->findOrFail($id);
        
        // Cek jika paket tidak ada soal
        if ($session->questions->count() == 0) {
            session()->flash('error', 'Paket soal ini masih kosong/belum ada soal.');
            return redirect()->route('user.dashboard');
        }

        // 2. Cek apakah user sedang mengerjakan (Resume) atau Baru Mulai
        $existingResult = ExamResult::where('user_id', $user->id)
            ->where('exam_session_id', $id)
            ->whereNull('score') // Score null berarti belum selesai
            ->first();

        if ($existingResult) {
            // --- RESUME UJIAN (Lanjutkan) ---
            $this->examResultId = $existingResult->id;
            
            // Hitung waktu selesai berdasarkan waktu mulai yg tersimpan di DB
            // Jika start_time null (data lama), pakai created_at
            $startTime = $existingResult->start_time ? Carbon::parse($existingResult->start_time) : $existingResult->created_at;
            $this->endTime = $startTime->addMinutes($session->duration);
            
            // Load jawaban yang sudah pernah disimpan
            $savedAnswers = ExamAnswer::where('exam_result_id', $existingResult->id)->get();
            foreach($savedAnswers as $ans) {
                $this->answers[$ans->question_id] = $ans->answer;
            }

        } else {
            // --- MULAI BARU (Fresh Start) ---
            $totalQ = $session->questions->count();

            $newResult = ExamResult::create([
    'user_id' => $user->id,
    'exam_session_id' => $id,
    'start_time' => now(),
    'score' => 0, // <--- UBAH DARI NULL MENJADI 0
    'total_questions' => $totalQ,
    'correct_answers' => 0
]);
            
            $this->examResultId = $newResult->id;
            $this->endTime = now()->addMinutes($session->duration);
        }

        // 3. Siapkan Data Soal ke Properti Livewire
        $this->questions = $session->questions; 
        $this->totalQuestions = $this->questions->count();
        
        // Load soal pertama
        $this->loadQuestion(0);
    }

    // --- NAVIGASI SOAL ---

    public function loadQuestion($index)
    {
        if (isset($this->questions[$index])) {
            $this->currentQuestion = $this->questions[$index];
            $this->currentQuestionIndex = $index;
        }
    }

    public function nextQuestion()
    {
        if ($this->currentQuestionIndex < $this->totalQuestions - 1) {
            $this->currentQuestionIndex++;
            $this->loadQuestion($this->currentQuestionIndex);
        }
    }

    public function prevQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
            $this->loadQuestion($this->currentQuestionIndex);
        }
    }

    // Method Jump (Loncat ke nomor soal tertentu)
    public function jumpToQuestion($index)
    {
        if ($index >= 0 && $index < $this->totalQuestions) {
            $this->currentQuestionIndex = $index;
            $this->loadQuestion($index);
        }
    }

    // --- SIMPAN JAWABAN ---

    // Dipanggil otomatis saat radio button diklik (wire:click)
    public function saveAnswer($questionId, $answer)
    {
        // 1. Update state lokal (biar UI responsif)
        $this->answers[$questionId] = $answer;

        // 2. Simpan ke Database (Realtime Saving)
        // Cek kunci jawaban untuk field is_correct
        $isCorrect = ($answer == $this->currentQuestion->correct_answer);

        ExamAnswer::updateOrCreate(
            [
                'exam_result_id' => $this->examResultId,
                'question_id' => $questionId
            ],
            [
                'answer' => $answer,
                'is_correct' => $isCorrect
            ]
        );
    }

    // --- SELESAI UJIAN ---

    public function finishExam()
    {
        // 1. Hitung Nilai Akhir dari Database (Lebih Akurat)
        // Ambil semua jawaban yang tersimpan untuk sesi ini
        $dbAnswers = ExamAnswer::where('exam_result_id', $this->examResultId)->get();
        
        $totalCorrect = 0;
        
        foreach($dbAnswers as $ans) {
            // Validasi ulang dengan kunci jawaban (Double Check)
            // Cari soal asli dari koleksi questions
            $q = $this->questions->firstWhere('id', $ans->question_id);
            
            if($q && $q->correct_answer == $ans->answer) {
                $totalCorrect++;
            }
        }

        // Rumus Skor: (Benar / Total Soal) * 100
        $finalScore = ($this->totalQuestions > 0) ? ($totalCorrect / $this->totalQuestions) * 100 : 0;

        // 2. Update status ExamResult menjadi selesai
        $result = ExamResult::find($this->examResultId);
        $result->update([
            'score' => $finalScore,
            'correct_answers' => $totalCorrect,
            'end_time' => now() // Waktu aktual selesai
        ]);

        // 3. Redirect ke Halaman Hasil
        return redirect()->route('user.exam.result', $this->examResultId);
    }

    public function render()
    {
        // Hitung sisa waktu (detik) untuk dikirim ke AlpineJS di View
        // Jika waktu server > waktu selesai, maka sisa waktu 0
        $timeLeft = $this->endTime->diffInSeconds(now());
        
        if (now() > $this->endTime) {
            $timeLeft = 0;
            // Opsional: Paksa finish jika waktu habis (bisa diaktifkan)
            // $this->finishExam(); 
        }

        return view('livewire.user.exam-page', [
            'timeLeft' => $timeLeft
        ]);
    }
}