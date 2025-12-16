<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hasil Ujian</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 2px 0; color: #555; }
        
        .stats-box { margin-bottom: 20px; padding: 10px; background: #f0f0f0; border: 1px solid #ddd; }
        .stats-box table { width: 100%; }
        .stats-box td { font-weight: bold; color: #333; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #999; padding: 6px; text-align: left; }
        table.data th { background-color: #eee; }
        
        .badge-lulus { color: green; font-weight: bold; }
        .badge-gagal { color: red; font-weight: bold; }
        
        .footer { margin-top: 40px; text-align: right; font-size: 10px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Hasil Ujian Kompetensi PPDS</h1>
        <p>Program Pendidikan Dokter Spesialis - Sistem Computer Based Test (CBT)</p>
        <p>Tanggal Cetak: {{ date('d F Y, H:i') }}</p>
    </div>

    <div class="stats-box">
        <table>
            <tr>
                <td>Total Peserta: {{ $stats['total_peserta'] }}</td>
                <td>Lulus: <span style="color:green">{{ $stats['lulus'] }}</span></td>
                <td>Gagal: <span style="color:red">{{ $stats['gagal'] }}</span></td>
                <td>Rata-rata Nilai: {{ round($stats['avg_score'], 1) }}</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 25%">Nama Dokter</th>
                <th style="width: 20%">Email</th>
                <th style="width: 20%">Waktu Ujian</th>
                <th style="width: 10%">Skor</th>
                <th style="width: 15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->user->name }}</td>
                <td>{{ $row->user->email }}</td>
                <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                <td style="font-weight: bold;">{{ round($row->score) }}</td>
                <td>
                    @if($row->score >= 70)
                        <span class="badge-lulus">LULUS</span>
                    @else
                        <span class="badge-gagal">TIDAK LULUS</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem CBT PPDS.
    </div>

</body>
</html>