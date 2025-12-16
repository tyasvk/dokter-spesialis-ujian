<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CaseLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Logbook extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    #[Title('E-Logbook Kegiatan')]

    public $isModalOpen = false;
    
    // Form Variables
    public $case_date, $patient_initials, $mr_number, $diagnosis, $procedure, $role, $supervisor, $notes;

    public function create()
    {
        $this->reset(['case_date', 'patient_initials', 'mr_number', 'diagnosis', 'procedure', 'role', 'supervisor', 'notes']);
        $this->case_date = date('Y-m-d'); // Default hari ini
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'case_date' => 'required|date',
            'patient_initials' => 'required|max:5',
            'mr_number' => 'required',
            'diagnosis' => 'required',
            'procedure' => 'required',
            'role' => 'required',
            'supervisor' => 'required',
        ]);

        CaseLog::create([
            'user_id' => Auth::id(),
            'case_date' => $this->case_date,
            'patient_initials' => strtoupper($this->patient_initials),
            'mr_number' => $this->mr_number,
            'diagnosis' => $this->diagnosis,
            'procedure' => $this->procedure,
            'role' => $this->role,
            'supervisor' => $this->supervisor,
            'notes' => $this->notes,
            'status' => 'pending' // Default butuh verifikasi
        ]);

        $this->isModalOpen = false;
        $this->dispatch('swal:modal', ['title' => 'Berhasil', 'text' => 'Kasus berhasil dicatat.', 'icon' => 'success']);
    }

    public function render()
    {
        $logs = CaseLog::where('user_id', Auth::id())
            ->latest('case_date')
            ->paginate(10);

        // Hitung statistik kecil
        $stats = [
            'total' => CaseLog::where('user_id', Auth::id())->count(),
            'operator' => CaseLog::where('user_id', Auth::id())->where('role', 'Operator')->count(),
            'verified' => CaseLog::where('user_id', Auth::id())->where('status', 'verified')->count(),
        ];

        return view('livewire.user.logbook', [
            'logs' => $logs,
            'stats' => $stats
        ]);
    }
}