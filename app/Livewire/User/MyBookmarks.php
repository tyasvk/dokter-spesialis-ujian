<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\SavedQuestion;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;

class MyBookmarks extends Component
{
    #[Layout('layouts.app')]
    #[Title('Soal Tersimpan & Catatan')]

    public function remove($id)
    {
        SavedQuestion::find($id)->delete();
        $this->dispatch('swal:modal', ['title' => 'Dihapus', 'text' => 'Soal dihapus dari bookmark.', 'icon' => 'success']);
    }

    public function render()
    {
        $bookmarks = SavedQuestion::with('question')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('livewire.user.my-bookmarks', [
            'bookmarks' => $bookmarks
        ]);
    }
}