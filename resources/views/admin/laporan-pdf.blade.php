<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - EskaHub</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .statistik { display: flex; gap: 20px; margin-bottom: 15px; }
        .stat-box { border: 1px solid #ccc; padding: 10px; flex: 1; text-align: center; }
        .stat-box h3 { margin: 0 0 5px 0; font-size: 12px; color: #666; }
        .stat-box p { margin: 0; font-size: 16px; font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h1>LAPORAN EKSTRAKURIKULER</h1>
        <p>EskaHub - Sistem Informasi Ekstrakurikuler Sekolah</p>
        <p>Tahun Ajaran: {{ date('Y') }}/{{ date('Y') + 1 }}</p>
    </div>

    <div class="statistik">
        <div class="stat-box">
            <h3>Total Siswa</h3>
            <p>{{ $totalSiswa }}</p>
        </div>
        <div class="stat-box">
            <h3>Program Aktif</h3>
            <p>{{ $programAktif }}</p>
        </div>
        <div class="stat-box">
            <h3>Pendaftaran Baru</h3>
            <p>{{ $pendaftaranBaru }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Ekstrakurikuler</th>
                <th>Pembina</th>
                <th>Jumlah Peserta</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskuls as $index => $ekskul)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $ekskul->nama }}</td>
                <td>{{ $ekskul->pembina->nama ?? '-' }}</td>
                <td>{{ $ekskul->total_peserta ?? 0 }}</td>
                <td>{{ ucfirst($ekskul->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>

</body>
</html>