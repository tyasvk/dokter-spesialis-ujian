<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LogbookVerified extends Notification
{
    use Queueable;

    public $logbook;

    public function __construct($logbook)
    {
        $this->logbook = $logbook;
    }

    public function via($notifiable)
    {
        return ['database']; // Simpan ke database, bukan kirim email
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Logbook Diverifikasi',
            'message' => 'Kasus pasien ' . $this->logbook->patient_initials . ' telah disetujui Admin.',
            'link' => route('user.logbook'), // Link saat diklik
            'icon' => 'check', // Penanda icon
            'color' => 'green'
        ];
    }
}