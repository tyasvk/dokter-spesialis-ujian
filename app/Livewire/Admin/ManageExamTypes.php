<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ExamType;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class ManageExamTypes extends Component
{
    #[Layout('layouts.app')]
    #[Title('Kelola Jenis Ujian')]

    public $types;
    public $typeId;
    public $name, $color = 'blue';
    public $isModalOpen = false;

    public function render()
    {
        $this->types = ExamType::all();
        return view('livewire.admin.manage-exam-types');
    }

    public function create()
    {
        $this->reset(['name', 'color', 'typeId']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $type = ExamType::findOrFail($id);
        $this->typeId = $id;
        $this->name = $type->name;
        $this->color = $type->color;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate(['name' => 'required', 'color' => 'required']);

        ExamType::updateOrCreate(['id' => $this->typeId], [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'color' => $this->color
        ]);

        $this->isModalOpen = false;
        $this->dispatch('swal:modal', ['title' => 'Berhasil', 'text' => 'Data disimpan.', 'icon' => 'success']);
    }

    public function delete($id)
    {
        ExamType::find($id)->delete();
        $this->dispatch('swal:modal', ['title' => 'Terhapus', 'text' => 'Data dihapus.', 'icon' => 'success']);
    }
}