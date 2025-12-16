<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads; // Wajib untuk Upload Gambar & Excel
use Livewire\WithPagination;
use App\Models\Question;
use App\Models\ExamSession;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport; // Pastikan file ini sudah dibuat
use Illuminate\Support\Facades\Storage;

class ManageQuestions extends Component
{
    use WithFileUploads, WithPagination;

    #[Layout('layouts.app')]
    #[Title('Bank Soal')]

    // State Modals
    public $isModalOpen = false;
    public $isImportModalOpen = false; // Modal Import

    // State Data CRUD
    public $questionId;
    public $exam_session_id;
    public $question_text, $category, $image, $image_path;
    public $option_a, $option_b, $option_c, $option_d, $correct_answer;
    public $discussion;

    // State Import
    public $importFile;

    // Filters
    public $search = '';
    public $filterSession = '';

    // Reset halaman saat search diketik
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Question::query();

        // Filter Search Text
        if ($this->search) {
            $query->where('question_text', 'like', '%' . $this->search . '%');
        }

        // Filter Dropdown Paket Ujian
        if ($this->filterSession) {
            $query->where('exam_session_id', $this->filterSession);
        }

        return view('livewire.admin.manage-questions', [
            'questions' => $query->with('examSession')->latest()->paginate(10),
            'sessions'  => ExamSession::where('is_active', true)->get() // Data untuk dropdown
        ]);
    }

    // --- CRUD MANUAL ---

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $q = Question::findOrFail($id);
        $this->questionId = $id;
        $this->exam_session_id = $q->exam_session_id;
        $this->question_text = $q->question_text;
        $this->category = $q->category;
        $this->image_path = $q->image_path; // Simpan path lama
        $this->option_a = $q->option_a;
        $this->option_b = $q->option_b;
        $this->option_c = $q->option_c;
        $this->option_d = $q->option_d;
        $this->correct_answer = $q->correct_answer;
        $this->discussion = $q->discussion;

        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'exam_session_id' => 'required',
            'question_text' => 'required',
            'category' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $data = [
            'exam_session_id' => $this->exam_session_id,
            'question_text' => $this->question_text,
            'category' => $this->category,
            'option_a' => $this->option_a,
            'option_b' => $this->option_b,
            'option_c' => $this->option_c,
            'option_d' => $this->option_d,
            'correct_answer' => $this->correct_answer,
            'discussion' => $this->discussion,
        ];

        // Handle Image Upload
        if ($this->image) {
            // Hapus gambar lama jika edit
            if ($this->image_path) {
                Storage::disk('public')->delete($this->image_path);
            }
            $data['image_path'] = $this->image->store('questions', 'public');
        }

        Question::updateOrCreate(['id' => $this->questionId], $data);

        $this->isModalOpen = false;
        $this->resetInputFields();
        $this->dispatch('swal:modal', ['title' => 'Berhasil', 'text' => 'Soal berhasil disimpan.', 'icon' => 'success']);
    }

    public function delete($id)
    {
        $q = Question::find($id);
        if ($q->image_path) {
            Storage::disk('public')->delete($q->image_path);
        }
        $q->delete();
        $this->dispatch('swal:modal', ['title' => 'Terhapus', 'text' => 'Soal dihapus.', 'icon' => 'success']);
    }

    // --- IMPORT EXCEL ---

    public function openImportModal()
    {
        $this->reset(['importFile', 'exam_session_id']); // Reset form import
        $this->isImportModalOpen = true;
    }

    public function import()
    {
        $this->validate([
            'importFile' => 'required|mimes:xlsx,xls',
            'exam_session_id' => 'required'
        ]);

        try {
            // Import menggunakan Class Import yang sudah dibuat
            // Kita kirim ID Sesi agar soal masuk ke paket yang benar
            Excel::import(new QuestionsImport($this->exam_session_id), $this->importFile);
            
            $this->isImportModalOpen = false;
            $this->reset(['importFile']);
            
            $this->dispatch('swal:modal', [
                'title' => 'Sukses', 
                'text' => 'Data soal berhasil diimport.', 
                'icon' => 'success'
            ]);

        } catch (\Exception $e) {
            $this->dispatch('swal:modal', [
                'title' => 'Gagal', 
                'text' => 'Terjadi kesalahan pada file Excel: ' . $e->getMessage(), 
                'icon' => 'error'
            ]);
        }
    }

    private function resetInputFields()
    {
        $this->reset([
            'questionId', 'exam_session_id', 'question_text', 'category', 'image', 'image_path',
            'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'discussion'
        ]);
    }
}