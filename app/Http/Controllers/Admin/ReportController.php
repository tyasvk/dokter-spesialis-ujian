<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function printAll()
    {
        // Ambil data untuk laporan (misal 100 terakhir)
        $data = ExamResult::with('user')->latest()->limit(100)->get();

        // Hitung statistik ringkas untuk header laporan
        $stats = [
            'total_peserta' => $data->count(),
            'lulus' => $data->where('score', '>=', 70)->count(),
            'gagal' => $data->where('score', '<', 70)->count(),
            'avg_score' => $data->avg('score')
        ];

        // Load View PDF
        $pdf = Pdf::loadView('admin.pdf.exam-report', [
            'data' => $data,
            'stats' => $stats
        ]);

        // Setup kertas A4 Potrait
        $pdf->setPaper('a4', 'portrait');

        // Download file
        return $pdf->stream('Laporan-Hasil-Ujian-PPDS.pdf');
    }
}