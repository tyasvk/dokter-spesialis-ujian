<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\ExamResult;
use App\Models\QuestionReport; // Model Laporan
use App\Models\SavedQuestion;  // Model Bookmark
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;

class ExamResultDetail extends Component
{
    public $examResult;

    // State untuk Lapor Masalah
    public $isReportModalOpen = false;
    public $reportQuestionId;
    public $issue_type = 'Kunci Jawaban Salah';
    public $description;

    // State untuk Catatan (Note)
    public $noteText = '';

    #[Layout('layouts.app')]
    #[Title('Hasil & Pembahasan')]

    public function mount($id)
    {
        // Ambil data hasil ujian + jawaban user + detail soalnya
        $this->examResult = ExamResult::with(['answers.question'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    // --- FITUR 1: LAPOR MASALAH ---
    public function openReportModal($qId)
    {
        $this->reportQuestionId = $qId;
        $this->isReportModalOpen = true;
    }

    public function closeReportModal()
    {
        $this->isReportModalOpen = false;
        $this->reset(['issue_type', 'description', 'reportQuestionId']);
    }

    public function submitReport()
    {
        $this->validate([
            'issue_type' => 'required',
            'description' => 'required|min:5'
        ]);

        QuestionReport::create([
            'user_id' => Auth::id(),
            'question_id' => $this->reportQuestionId,
            'issue_type' => $this->issue_type,
            'description' => $this->description,
        ]);

        $this->closeReportModal();

        $this->dispatch('swal:modal', [
            'title' => 'Terima Kasih',
            'text' => 'Laporan Anda telah dikirim ke tim soal.',
            'icon' => 'success'
        ]);
    }

    // --- FITUR 2: BOOKMARK & CATATAN ---
    public function toggleBookmark($questionId)
    {
        $exists = SavedQuestion::where('user_id', Auth::id())
                    ->where('question_id', $questionId)
                    ->first();

        if ($exists) {
            $exists->delete();
            $msg = 'Bookmark dihapus.';
        } else {
            SavedQuestion::create([
                'user_id' => Auth::id(),
                'question_id' => $questionId
            ]);
            $msg = 'Soal berhasil disimpan ke Bookmark.';
        }

        // Refresh agar UI berubah
        $this->dispatch('swal:modal', ['title' => 'Info', 'text' => $msg, 'icon' => 'success']);
    }

    public function saveNote($questionId)
    {
        SavedQuestion::updateOrCreate(
            ['user_id' => Auth::id(), 'question_id' => $questionId],
            ['note' => $this->noteText]
        );

        $this->noteText = '';
        $this->dispatch('swal:modal', ['title' => 'Tersimpan', 'text' => 'Catatan berhasil disimpan.', 'icon' => 'success']);
    }

    public function render()
    {
        return view('livewire.user.exam-result-detail');
    }
}