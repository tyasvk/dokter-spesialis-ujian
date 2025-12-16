<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ---------------------------------------------------
        // 1. DATA USER (ADMIN & PESERTA)
        // ---------------------------------------------------
        
        // Buat Admin
        User::create([
            'name' => 'Admin Panitia Ujian',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Buat User (Peserta Calon PPDS)
        User::create([
            'name' => 'dr. Aditya Sp.Muda',
            'email' => 'dokter@gmail.com',
            'role' => 'user',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // ---------------------------------------------------
        // 2. BANK SOAL PPDS (KASUS KLINIS / VIGNETTE)
        // ---------------------------------------------------

        $questions = [
            // SOAL 1: KARDIOLOGI (Emergency)
            [
                'category' => 'Kardiologi',
                'question_text' => 'Seorang laki-laki berusia 58 tahun dibawa ke IGD dengan keluhan nyeri dada kiri seperti tertindih beban berat yang menjalar ke rahang dan lengan kiri, dirasakan sejak 3 jam yang lalu. Riwayat merokok (+), Hipertensi tidak terkontrol. Pada pemeriksaan fisik: TD 100/60 mmHg, HR 110x/m, RR 24x/m. Gambaran EKG menunjukkan ST Elevasi > 2mm pada lead V1-V4. Enzim Troponin T meningkat tajam. Apa diagnosis kerja yang paling tepat?',
                'option_a' => 'STEMI Inferior',
                'option_b' => 'STEMI Anterior Ekstensif',
                'option_c' => 'NSTEMI High Risk',
                'option_d' => 'Unstable Angina Pectoris',
                'correct_answer' => 'b',
                'image_path' => null, // Bisa diisi 'path/to/ekg.jpg' jika ada gambar
                'discussion' => 'ST Elevasi pada lead V1-V4 (Precordial leads) menunjukkan adanya infark pada dinding Anterior jantung. Karena melibatkan V1 sampai V4, disebut Anterior Ekstensif. STEMI Inferior biasanya terlihat di II, III, aVF.',
            ],

            // SOAL 2: RESPIROLOGI (Asthma Classification)
            [
                'category' => 'Respirologi',
                'question_text' => 'Wanita 25 tahun datang untuk kontrol asma. Pasien mengeluhkan sesak napas muncul sekitar 2 kali seminggu. Gejala malam hari muncul 3 kali dalam sebulan terakhir. Aktivitas sehari-hari tidak terganggu. APE (Arus Puncak Ekspirasi) terukur > 80% prediksi. Berdasarkan klasifikasi GINA, termasuk derajat asma apakah pasien ini?',
                'option_a' => 'Intermiten',
                'option_b' => 'Persisten Ringan',
                'option_c' => 'Persisten Sedang',
                'option_d' => 'Persisten Berat',
                'correct_answer' => 'b',
                'image_path' => null,
                'discussion' => 'Kriteria Persisten Ringan: Gejala > 1x/minggu tapi < 1x/hari. Gejala malam > 2x/bulan. APE/VEP1 > 80%. Pasien ini memenuhi kriteria gejala malam dan frekuensi mingguan.',
            ],

            // SOAL 3: BEDAH / TRAUMA (ATLS)
            [
                'category' => 'Bedah & Emergency',
                'question_text' => 'Seorang korban kecelakaan lalu lintas dibawa ke IGD dengan penurunan kesadaran. Tampak jejas pada dada kanan. Pemeriksaan fisik: TD 70/50 mmHg, Nadi 130x/m, JVP meningkat, terdengar suara napas menghilang pada dada kanan, dan trakea terdorong ke kiri. Tindakan awal life-saving yang harus SEGERA dilakukan adalah?',
                'option_a' => 'Foto Thorax AP',
                'option_b' => 'Pemasangan WSD (Water Sealed Drainage)',
                'option_c' => 'Needle Decompression (Thoracentesis)',
                'option_d' => 'Intubasi Endotrakeal',
                'correct_answer' => 'c',
                'image_path' => null,
                'discussion' => 'Pasien mengalami Tension Pneumothorax (Syok + Deviasi Trakea + JVP naik). Tindakan awal (Immediate) adalah Needle Decompression di ICS 2 linea midclavicularis atau ICS 5 linea axillaris anterior. WSD dilakukan setelah dekompresi jarum (Definitive).',
            ],

            // SOAL 4: GASTROENTEROHEPATOLOGI
            [
                'category' => 'Gastroenterologi',
                'question_text' => 'Laki-laki 45 tahun datang dengan muntah darah berwarna merah segar. Riwayat sering minum alkohol. Pemeriksaan fisik: Sclera ikterik, perut buncit dengan undulasi positif, dan terdapat spider nevi di dada. Apa penyebab paling mungkin dari perdarahan tersebut?',
                'option_a' => 'Gastritis Erosiva',
                'option_b' => 'Pecah Varises Esofagus',
                'option_c' => 'Sindrom Mallory-Weiss',
                'option_d' => 'Ulkus Peptikum',
                'correct_answer' => 'b',
                'image_path' => null,
                'discussion' => 'Tanda sirosis hepatis (Ikterik, Ascites/Undulasi, Spider Nevi) + Muntah darah segar (Hematemesis) sangat mengarahkan pada Pecah Varises Esofagus akibat Hipertensi Portal.',
            ],

            // SOAL 5: PEDIATRI (Anak)
            [
                'category' => 'Pediatri',
                'question_text' => 'Bayi laki-laki usia 9 bulan dibawa dengan keluhan BAB cair 10x per hari, tidak ada darah, tidak ada lendir. Anak tampak rewel dan kehausan, minum sangat lahap. Mata tampak sedikit cekung, turgor kulit kembali lambat. Menurut panduan MTBS, klasifikasi dehidrasi anak ini adalah?',
                'option_a' => 'Dehidrasi Berat',
                'option_b' => 'Dehidrasi Ringan-Sedang',
                'option_c' => 'Tanpa Dehidrasi',
                'option_d' => 'Syok Hipovolemik',
                'correct_answer' => 'b',
                'image_path' => null,
                'discussion' => 'Tanda Dehidrasi Ringan-Sedang (MTBS): Gelisah/Rewel DAN Haus/Minum Lahap. Mata cekung dan turgor lambat juga mendukung. Jika Dehidrasi Berat, anak biasanya letargis/tidak sadar dan tidak bisa minum.',
            ]
        ];

        // Loop Insert Data
        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}