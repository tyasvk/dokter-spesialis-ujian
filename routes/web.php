<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ====================================================
// 1. IMPORT LIVEWIRE COMPONENTS (ADMIN)
// ====================================================
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\ManageExamSessions; // Paket Ujian
use App\Livewire\Admin\ManageQuestions;    // Bank Soal
use App\Livewire\Admin\ExamMonitor;        // Monitoring Hasil
use App\Livewire\Admin\ManageMaterials;    // E-Library (Upload)
use App\Livewire\Admin\VerifyLogbook;      // Verifikasi Logbook
use App\Livewire\Admin\ManageReports;      // Laporan Masalah Soal
use App\Livewire\Admin\ManageAnnouncements;// Papan Pengumuman
use App\Livewire\Admin\ManageUsers;        // Manajemen User

// ====================================================
// 2. IMPORT LIVEWIRE COMPONENTS (USER)
// ====================================================
use App\Livewire\User\UserDashboard;
use App\Livewire\User\ExamPage;            // Halaman Mengerjakan Ujian
use App\Livewire\User\ExamResultDetail;    // Detail Hasil & Pembahasan
use App\Livewire\User\Logbook;             // Input Logbook Kasus
use App\Livewire\User\StudyMaterials;      // Baca Materi (E-Library)
use App\Livewire\User\MyBookmarks;         // Soal Tersimpan
use App\Livewire\User\Leaderboard;         // Peringkat Nasional
use App\Livewire\User\ProfileSettings;     // Pengaturan Akun

// ====================================================
// 3. IMPORT CONTROLLERS (NON-LIVEWIRE)
// ====================================================
use App\Http\Controllers\Admin\ReportController;      // Cetak PDF Laporan
use App\Http\Controllers\User\CertificateController;  // Download Sertifikat

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Landing Page)
Route::view('/', 'welcome');

// Route Profile Bawaan Breeze/Jetstream
Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Auth Routes (Login, Register, Reset Password, dll)
require __DIR__.'/auth.php';

// --- LOGIC REDIRECT DASHBOARD UTAMA ---
// Mengarahkan user ke dashboard yang sesuai berdasarkan Role
Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ====================================================
// GROUP ROUTE ADMIN
// Middleware: Login + Role Admin
// ====================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Dashboard Utama Admin
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        
        // 1. Manajemen Ujian
        Route::get('/sessions', ManageExamSessions::class)->name('sessions'); // Paket Ujian
        Route::get('/questions', ManageQuestions::class)->name('questions');  // Bank Soal
        
        // 2. Monitoring & Laporan Nilai
        Route::get('/monitor', ExamMonitor::class)->name('monitor');
        Route::get('/report/print', [ReportController::class, 'printAll'])->name('print.report');
        
        // 3. E-Library (Upload Materi)
        Route::get('/materials', ManageMaterials::class)->name('materials');

        // 4. Verifikasi Logbook Residen
        Route::get('/logbook-verify', VerifyLogbook::class)->name('logbook');

        // 5. Laporan Masalah Soal (Feedback dari User)
        Route::get('/reports', ManageReports::class)->name('reports');

        // 6. Papan Pengumuman
        Route::get('/announcements', ManageAnnouncements::class)->name('announcements');

        // 7. Manajemen Akun User
        Route::get('/users', ManageUsers::class)->name('users');

        // 8. Pengaturan Sistem (Opsional)                  
        Route::get('/exam-types', \App\Livewire\Admin\ManageExamTypes::class)->name('exam-types');
    });


// ====================================================
// GROUP ROUTE USER (PESERTA)
// Middleware: Login + Role User
// ====================================================
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        
        // Dashboard Utama Peserta
        Route::get('/dashboard', UserDashboard::class)->name('dashboard');

        // 1. Sistem Ujian (CBT)
        // Parameter {id} adalah ID Paket Ujian (Session)
        Route::get('/ujian/mulai/{id}', ExamPage::class)->name('exam.start');
        Route::get('/ujian/hasil/{id}', ExamResultDetail::class)->name('exam.result');
        
        // 2. Download Sertifikat (Jika Lulus)
        Route::get('/sertifikat/{id}', [CertificateController::class, 'download'])->name('certificate.download');

        // 3. Logbook Kegiatan
        Route::get('/logbook', Logbook::class)->name('logbook');

        // 4. Materi Belajar
        Route::get('/library', StudyMaterials::class)->name('library');

        // 5. Bookmark & Catatan
        Route::get('/bookmarks', MyBookmarks::class)->name('bookmarks');

        // 6. Fitur Gamifikasi & Akun
        Route::get('/leaderboard', Leaderboard::class)->name('leaderboard');
        Route::get('/settings', ProfileSettings::class)->name('settings');
    });