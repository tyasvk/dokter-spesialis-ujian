<?php

namespace App\Livewire\Shared;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationBell extends Component
{
    public function markAsRead($notificationId, $link)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        
        if($notification) {
            $notification->markAsRead();
        }

        return redirect()->to($link);
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        return view('livewire.shared.notification-bell', [
            'notifications' => Auth::user()->unreadNotifications, // Hanya ambil yang belum dibaca
            'count' => Auth::user()->unreadNotifications->count()
        ]);
    }
}