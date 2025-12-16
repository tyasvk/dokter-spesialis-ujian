<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ExamResult;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function download($examId)
    {
        // 1. Cari Data Ujian
        $examResult = ExamResult::with('user')
            ->where('id', $examId)
            ->where('user_id', Auth::id()) // Pastikan punya user yang login
            ->firstOrFail();

        // 2. Validasi Kelulusan (Security Check)
        if ($examResult->score < 70) {
            abort(403, 'Maaf, Anda tidak lulus pada ujian ini sehingga sertifikat tidak tersedia.');
        }

        // 3. Generate Nomor Seri Sertifikat (Format: CERT-TAHUN-USERID-EXAMID)
        $serialNumber = 'CERT-' . date('Y') . '-' . str_pad($examResult->user_id, 4, '0', STR_PAD_LEFT) . '-' . str_pad($examResult->id, 5, '0', STR_PAD_LEFT);

        // 4. Load View PDF
        $pdf = Pdf::loadView('user.pdf.certificate', [
            'result' => $examResult,
            'serial' => $serialNumber,
            'date'   => $examResult->created_at->translatedFormat('d F Y') // Format Tanggal Indo
        ]);

        // 5. Setup Kertas A4 Landscape
        $pdf->setPaper('a4', 'landscape');

        // 6. Download
        return $pdf->stream('Sertifikat-Kompetensi-' . $examResult->user->name . '.pdf');
    }
}