<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Announcement;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ManageAnnouncements extends Component
{
    #[Layout('layouts.app')]
    #[Title('Kelola Pengumuman')]

    public $title, $content, $type = 'info';
    public $announcementId;
    public $isModalOpen = false;

    public function render()
    {
        return view('livewire.admin.manage-announcements', [
            'announcements' => Announcement::latest()->get()
        ]);
    }

    public function create()
    {
        $this->reset(['title', 'content', 'type', 'announcementId']);
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'content' => 'required',
            'type' => 'required'
        ]);

        Announcement::updateOrCreate(
            ['id' => $this->announcementId],
            ['title' => $this->title, 'content' => $this->content, 'type' => $this->type, 'is_active' => true]
        );

        $this->isModalOpen = false;
        $this->dispatch('swal:modal', ['title' => 'Berhasil', 'text' => 'Pengumuman disimpan.', 'icon' => 'success']);
    }

    public function edit($id)
    {
        $data = Announcement::find($id);
        $this->announcementId = $data->id;
        $this->title = $data->title;
        $this->content = $data->content;
        $this->type = $data->type;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Announcement::find($id)->delete();
    }

    public function toggleStatus($id)
    {
        $ann = Announcement::find($id);
        $ann->update(['is_active' => !$ann->is_active]);
    }
}