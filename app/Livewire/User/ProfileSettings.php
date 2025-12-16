<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileSettings extends Component
{
    #[Layout('layouts.app')]
    #[Title('Pengaturan Akun')]

    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ];

        // Jika password diisi, validasi password
        if (!empty($this->password)) {
            $rules['password'] = 'required|min:8|confirmed';
        }

        $this->validate($rules);

        $user->name = $this->name;
        $user->email = $this->email;

        if (!empty($this->password)) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        // SweetAlert Notifikasi
        $this->dispatch('swal:modal', [
            'title' => 'Berhasil!',
            'text'  => 'Profil Anda telah diperbarui.',
            'icon'  => 'success'
        ]);
        
        // Reset field password
        $this->reset(['password', 'password_confirmation']);
    }

    public function render()
    {
        return view('livewire.user.profile-settings');
    }
}