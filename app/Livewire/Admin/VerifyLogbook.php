<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\CaseLog;
use App\Notifications\LogbookVerified; // Import Notifikasi
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class VerifyLogbook extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    #[Title('Verifikasi Logbook')]

    public function verify($id)
    {
        $log = CaseLog::find($id);
        
        if ($log) {
            // Update status jadi verified
            $log->update(['status' => 'verified']);

            // KIRIM NOTIFIKASI KE USER (RESIDEN)
            // Pastikan user masih ada, lalu kirim notifikasi
            if($log->user) {
                $log->user->notify(new LogbookVerified($log));
            }

            // Tampilkan SweetAlert Sukses
            $this->dispatch('swal:modal', [
                'title' => 'Terverifikasi', 
                'text' => 'Logbook disetujui & notifikasi dikirim ke residen.', 
                'icon' => 'success'
            ]);
        }
    }

    public function reject($id)
    {
        $log = CaseLog::find($id);
        if ($log) {
            $log->update(['status' => 'rejected']);
            
            // Opsional: Anda bisa buat notifikasi untuk penolakan juga jika mau
            $this->dispatch('swal:modal', [
                'title' => 'Ditolak', 
                'text' => 'Status logbook diubah menjadi Ditolak.', 
                'icon' => 'warning'
            ]);
        }
    }

    public function render()
    {
        // Tampilkan yang 'pending' paling atas, baru sisanya
        $logs = CaseLog::with('user')
            ->orderByRaw("FIELD(status, 'pending', 'verified', 'rejected')")
            ->latest('case_date')
            ->paginate(15);

        return view('livewire.admin.verify-logbook', [
            'logs' => $logs
        ]);
    }
}