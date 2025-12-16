<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ExamResult;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ExamMonitor extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    #[Title('Monitoring Hasil Ujian')]

    public $search = '';

    // Reset pagination saat search diketik
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Query Join ke User untuk cari nama
        $results = ExamResult::with('user')
            ->whereHas('user', function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.exam-monitor', [
            'results' => $results
        ]);
    }
}