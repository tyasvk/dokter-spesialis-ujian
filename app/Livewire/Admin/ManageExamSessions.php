<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ExamSession;
use App\Models\ExamType; // Import Model Jenis Ujian
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ManageExamSessions extends Component
{
    #[Layout('layouts.app')]
    #[Title('Kelola Paket Ujian')]

    public $sessions;
    public $sessionId;
    
    // Form Fields
    public $title, $description, $duration = 60;
    public $exam_type_id; // Field Baru: Jenis Ujian

    public $isModalOpen = false;

    public function render()
    {
        // Load Sesi beserta relasi Jenis Ujian (Eager Loading)
        $this->sessions = ExamSession::with('examType')->latest()->get();
        
        // Load Semua Jenis Ujian untuk Dropdown
        $types = ExamType::all();

        return view('livewire.admin.manage-exam-sessions', [
            'types' => $types
        ]);
    }

    public function create()
    {
        $this->reset(['title', 'description', 'duration', 'sessionId', 'exam_type_id']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $session = ExamSession::findOrFail($id);
        $this->sessionId = $id;
        $this->title = $session->title;
        $this->description = $session->description;
        $this->duration = $session->duration;
        $this->exam_type_id = $session->exam_type_id; // Load Jenis Ujian
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'title' => 'required|min:3',
            'duration' => 'required|numeric|min:1',
            'exam_type_id' => 'nullable|exists:exam_types,id', // Validasi Jenis
        ]);

        ExamSession::updateOrCreate(['id' => $this->sessionId], [
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'exam_type_id' => $this->exam_type_id, // Simpan Jenis
            'is_active' => true, 
        ]);

        $this->isModalOpen = false;
        $this->dispatch('swal:modal', [
            'title' => 'Berhasil!',
            'text' => 'Paket ujian berhasil disimpan.',
            'icon' => 'success'
        ]);
    }

    public function delete($id)
    {
        ExamSession::find($id)->delete();
        $this->dispatch('swal:modal', [
            'title' => 'Terhapus!',
            'text' => 'Paket ujian dihapus.',
            'icon' => 'success'
        ]);
    }

    public function toggleStatus($id)
    {
        $session = ExamSession::find($id);
        $session->update(['is_active' => !$session->is_active]);
    }
}