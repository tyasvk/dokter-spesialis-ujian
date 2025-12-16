<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Material;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class StudyMaterials extends Component
{
    #[Layout('layouts.app')]
    #[Title('E-Library PPDS')]

    public $filter = '';

    public function render()
    {
        $materials = Material::query()
            ->when($this->filter, function($q) {
                $q->where('category', $this->filter);
            })
            ->latest()
            ->get();

        return view('livewire.user.study-materials', [
            'materials' => $materials
        ]);
    }
}