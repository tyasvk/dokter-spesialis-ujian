<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Material;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Storage;

class ManageMaterials extends Component
{
    use WithFileUploads, WithPagination;

    #[Layout('layouts.app')]
    #[Title('Kelola Materi Belajar')]

    public $isModalOpen = false;
    public $materialId;
    
    // Form Inputs
    public $title, $description, $category, $pdf_file, $cover_image;

    public function render()
    {
        return view('livewire.admin.manage-materials', [
            'materials' => Material::latest()->paginate(8)
        ]);
    }

    public function create()
    {
        $this->reset(['title', 'description', 'category', 'pdf_file', 'cover_image', 'materialId']);
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        $mat = Material::find($id);
        if($mat->file_path) Storage::disk('public')->delete($mat->file_path);
        if($mat->cover_path) Storage::disk('public')->delete($mat->cover_path);
        $mat->delete();

        $this->dispatch('swal:modal', ['title' => 'Terhapus!', 'text' => 'Materi berhasil dihapus.', 'icon' => 'success']);
    }

    public function store()
    {
        $this->validate([
            'title' => 'required|min:3',
            'category' => 'required',
            'pdf_file' => 'required|mimes:pdf|max:10240', // Max 10MB
            'cover_image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $pdfPath = $this->pdf_file->store('materials/pdfs', 'public');
        $coverPath = $this->cover_image ? $this->cover_image->store('materials/covers', 'public') : null;

        Material::create([
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'file_path' => $pdfPath,
            'cover_path' => $coverPath,
        ]);

        $this->isModalOpen = false;
        $this->dispatch('swal:modal', ['title' => 'Berhasil!', 'text' => 'Materi berhasil diupload.', 'icon' => 'success']);
    }
}