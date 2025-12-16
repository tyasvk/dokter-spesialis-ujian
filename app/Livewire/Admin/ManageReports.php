<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\QuestionReport;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ManageReports extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    #[Title('Laporan Masalah Soal')]

    public function markAsResolved($id)
    {
        QuestionReport::find($id)->update(['status' => 'resolved']);
        $this->dispatch('swal:modal', ['title' => 'Selesai', 'text' => 'Laporan ditandai selesai.', 'icon' => 'success']);
    }

    public function markAsIgnored($id)
    {
        QuestionReport::find($id)->update(['status' => 'ignored']);
    }

    public function delete($id)
    {
        QuestionReport::find($id)->delete();
    }

    public function render()
    {
        // Tampilkan yang pending duluan
        $reports = QuestionReport::with(['user', 'question'])
            ->orderByRaw("FIELD(status, 'pending', 'resolved', 'ignored')")
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-reports', [
            'reports' => $reports
        ]);
    }
}