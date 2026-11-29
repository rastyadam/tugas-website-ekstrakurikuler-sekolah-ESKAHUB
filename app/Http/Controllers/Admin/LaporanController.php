<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use App\Models\MemberSiswa;
use App\Exports\LaporanExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        // 1. Statistik Atas
        $totalSiswa = MemberSiswa::count();
        $programAktif = Ekstrakurikuler::where('status', 'aktif')->count();
        $pendaftaranBaru = Pendaftaran::whereMonth('created_at', now()->month)->count();
        
        // 2. Data Tabel
        $ekskuls = Ekstrakurikuler::with('pembina')
            ->withCount(['pendaftarans as total_peserta' => function ($query) {
                $query->where('status', 'diterima');
            }])
            ->latest()
            ->paginate(10);

        // 3. Hitung Total Kuota Keseluruhan (Untuk Statistik Atas)
        // Rata-rata kapasitas ekskul terisi
        $totalKuota = Ekstrakurikuler::sum('kuota');
        $totalPesertaDiterima = Pendaftaran::where('status', 'diterima')->count();
        
        $rataKehadiran = $totalKuota > 0 
            ? round(($totalPesertaDiterima / $totalKuota) * 100) 
            : 0;

        // 4. Hitung Persentase Kuota per Ekskul
        foreach ($ekskuls as $ekskul) {
            $kuota = $ekskul->kuota > 0 ? $ekskul->kuota : 1; // hindari division by zero
            $peserta = $ekskul->total_peserta ?? 0;
            
            // Hitung persentase, maksimal 100%
            $persen = round(($peserta / $kuota) * 100);
            $ekskul->persentase_kuota = min(100, $persen); 
        }

        return view('admin.laporan', compact(
            'totalSiswa', 
            'programAktif', 
            'pendaftaranBaru', 
            'rataKehadiran',
            'ekskuls'
        ));
    }

    public function export()
    {
        return Excel::download(new LaporanExport, 'laporan_ekstrakurikuler_' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        $totalSiswa = MemberSiswa::count();
        $programAktif = Ekstrakurikuler::where('status', 'aktif')->count();
        $pendaftaranBaru = Pendaftaran::whereMonth('created_at', now()->month)->count();
        
        $ekskuls = Ekstrakurikuler::with('pembina')
            ->withCount(['pendaftarans as total_peserta' => function ($query) {
                $query->where('status', 'diterima');
            }])
            ->latest()
            ->get();

        return view('admin.laporan-pdf', compact(
            'totalSiswa', 
            'programAktif', 
            'pendaftaranBaru',
            'ekskuls'
        ));
    }
}