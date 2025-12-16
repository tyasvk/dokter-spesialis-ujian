<!DOCTYPE html>
<html>
<head>
    <title>Sertifikat Kompetensi</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; }
        .container {
            width: 100%;
            height: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        .border-pattern {
            width: 100%;
            height: 650px; /* Tinggi fix A4 Landscape kira-kira */
            border: 10px solid #1e3a8a; /* Biru Tua */
            padding: 5px;
            position: relative;
        }
        .inner-border {
            width: 100%;
            height: 100%;
            border: 2px solid #daa520; /* Emas */
            padding: 40px;
            box-sizing: border-box;
            text-align: center;
            background: #fff;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .title {
            font-size: 42px;
            font-weight: bold;
            color: #333;
            margin: 0;
            font-family: 'Times New Roman', serif;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 18px;
            color: #666;
            margin-top: 10px;
        }
        .presented-to {
            margin-top: 30px;
            font-size: 14px;
            color: #555;
            font-style: italic;
        }
        .recipient-name {
            font-size: 36px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 20px 0;
            border-bottom: 1px solid #ccc;
            display: inline-block;
            padding-bottom: 10px;
            min-width: 400px;
        }
        .description {
            font-size: 16px;
            color: #444;
            line-height: 1.6;
            margin-top: 10px;
        }
        .score-box {
            margin: 20px auto;
            padding: 10px 30px;
            background-color: #f0fdf4;
            border: 1px solid #16a34a;
            border-radius: 50px;
            display: inline-block;
            color: #166534;
            font-weight: bold;
            font-size: 18px;
        }
        .footer {
            margin-top: 60px;
            display: table;
            width: 100%;
        }
        .col {
            display: table-cell;
            width: 33%;
            vertical-align: bottom;
        }
        .signature-line {
            width: 200px;
            border-top: 1px solid #333;
            margin: 10px auto 5px;
        }
        .serial-no {
            font-size: 10px;
            color: #999;
            position: absolute;
            bottom: 10px;
            right: 20px;
            font-family: monospace;
        }
        .medal-icon {
            font-size: 50px;
            color: #daa520;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="border-pattern">
            <div class="inner-border">
                
                <div class="logo">CBT PPDS INDONESIA</div>

                <div class="medal-icon">&#9733;</div> <h1 class="title">Sertifikat Kelulusan</h1>
                <p class="subtitle">Certificate of Competence</p>

                <p class="presented-to">Diberikan kepada / This is to certify that</p>

                <div class="recipient-name">{{ $result->user->name }}</div>

                <p class="description">
                    Telah menyelesaikan Simulasi Ujian Kompetensi Dokter Spesialis<br>
                    dengan predikat <strong>LULUS (COMPETENT)</strong>.
                </p>

                <div class="score-box">
                    NILAI AKHIR: {{ round($result->score) }} / 100
                </div>

                <div class="footer">
                    <div class="col" style="text-align: left">
                        <p style="margin-bottom: 60px;">Terverifikasi Oleh:</p>
                        <div class="signature-line" style="margin: 0;"></div>
                        <strong>Sistem CBT</strong>
                    </div>
                    
                    <div class="col">
                        </div>

                    <div class="col" style="text-align: center">
                        <p style="margin-bottom: 60px;">Jakarta, {{ $date }}</p>
                        <div class="signature-line"></div>
                        <strong>Ketua Panitia Ujian</strong>
                    </div>
                </div>

                <div class="serial-no">Serial: {{ $serial }}</div>
            </div>
        </div>
    </div>
</body>
</html>