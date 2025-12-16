<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\On; // Untuk Event Delete

class ManageUsers extends Component
{
    use WithPagination;

    #[Layout('layouts.app')]
    #[Title('Manajemen User')]

    public $search = '';
    public $isModalOpen = false;
    public $isEditing = false;
    public $userId;

    // Form Fields
    public $name, $email, $password, $role = 'user';

    // Reset halaman saat searching
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['name', 'email', 'password', 'role', 'userId', 'isEditing']);
        $this->isModalOpen = true;
        $this->isEditing = false;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = ''; // Kosongkan password saat edit (opsional diisi)
        
        $this->isEditing = true;
        $this->isModalOpen = true;
    }

    public function store()
    {
        // Validasi Dinamis
        $rules = [
            'name' => 'required|min:3',
            'role' => 'required|in:admin,user',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->userId)],
        ];

        // Jika mode Create, password wajib. Jika Edit, password opsional.
        if (!$this->userId) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        // Hanya update password jika diisi
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->userId) {
            User::find($this->userId)->update($data);
            $msg = 'User berhasil diperbarui.';
        } else {
            // Default verifikasi email langsung aktif
            $data['email_verified_at'] = now(); 
            User::create($data);
            $msg = 'User baru berhasil dibuat.';
        }

        $this->closeModal();
        
        // SweetAlert Sukses
        $this->dispatch('swal:modal', [
            'title' => 'Berhasil!',
            'text'  => $msg,
            'icon'  => 'success'
        ]);
    }

    #[On('deleteUser')]
    public function deleteUser($id)
    {
        // Cegah hapus diri sendiri
        if ($id == auth()->id()) {
            $this->dispatch('swal:modal', [
                'title' => 'Error!',
                'text'  => 'Anda tidak bisa menghapus akun sendiri.',
                'icon'  => 'error'
            ]);
            return;
        }

        User::find($id)->delete();

        $this->dispatch('swal:modal', [
            'title' => 'Terhapus!',
            'text'  => 'User telah dihapus.',
            'icon'  => 'success'
        ]);
    }

    public function render()
    {
        $users = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orderBy('role', 'asc') // Admin duluan
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-users', [
            'users' => $users
        ]);
    }
}