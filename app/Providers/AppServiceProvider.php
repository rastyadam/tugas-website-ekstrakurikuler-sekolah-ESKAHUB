<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengumuman;
use App\Models\JadwalLatihan;
use App\Models\JadwalSeleksi;
use App\Models\Pendaftaran;
use App\Models\Ekstrakurikuler;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ==========================================
        // 1. NOTIFIKASI UNTUK LAYOUT SISWA
        // ==========================================
        View::composer('student.layouts.app', function ($view) {
            if (!Auth::check() || Auth::user()->peran !== 'siswa') {
                return;
            }

            $siswa = Auth::user()->memberSiswa;

            if (!$siswa) {
                $view->with('notifikasis', collect([]));
                return;
            }

            // 1. SEMUA ekskul yang didaftari (pending / diterima / ditolak)
            //    → untuk pengumuman & jadwal seleksi
            $ekskulIdsSemua = Pendaftaran::where('member_id', $siswa->id)
                ->pluck('ekstrakurikuler_id');

            // 2. Ekskul yang DITERIMA saja
            //    → untuk jadwal latihan (latihan cuma untuk anggota)
            $ekskulIdsDiterima = Pendaftaran::where('member_id', $siswa->id)
                ->where('status', 'diterima')
                ->pluck('ekstrakurikuler_id');

            // 3. Pengumuman (umum + khusus untuk siswa ini)
            $pengumumans = Pengumuman::with('ekstrakurikuler')
                ->whereIn('ekstrakurikuler_id', $ekskulIdsSemua)
                ->where(function ($q) use ($siswa) {
                    $q->whereNull('peserta_id')
                      ->orWhere('peserta_id', $siswa->id);
                })
                ->latest()
                ->take(5)
                ->get();

            // 4. Jadwal Seleksi (untuk pendaftaran siswa ini, status apa pun)
            $jadwalSeleksis = JadwalSeleksi::with(['pendaftaran.ekstrakurikuler'])
                ->whereHas('pendaftaran', function ($q) use ($siswa) {
                    $q->where('member_id', $siswa->id);
                })
                ->latest()
                ->take(5)
                ->get();

            // 5. Jadwal Latihan (hanya untuk ekskul yang sudah diterima)
            $jadwals = JadwalLatihan::with('ekstrakurikuler')
                ->whereIn('ekstrakurikuler_id', $ekskulIdsDiterima)
                ->latest()
                ->take(5)
                ->get();

            // Gabungkan & urutkan
            $notifikasis = $pengumumans
                ->concat($jadwalSeleksis)
                ->concat($jadwals)
                ->sortByDesc('created_at')
                ->take(5)
                ->values();

            $view->with('notifikasis', $notifikasis);
        });

        // ==========================================
        // 2. NOTIFIKASI UNTUK LAYOUT PEMBINA
        // ==========================================
        View::composer('pembina.layouts.app', function ($view) {
            if (!Auth::check() || Auth::user()->peran !== 'pembina') {
                return;
            }

            $pembina = Auth::user()->pembina;

            if (!$pembina) {
                $view->with('notifikasiPembinas', collect([]));
                return;
            }

            $ekskulIds = Ekstrakurikuler::where('pembina_id', $pembina->id)->pluck('id');

            // Ambil 5 pendaftar baru (status pending) di ekskul yang diampu
            $notifikasiPembinas = Pendaftaran::with(['member', 'ekstrakurikuler'])
                ->whereIn('ekstrakurikuler_id', $ekskulIds)
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();

            $view->with('notifikasiPembinas', $notifikasiPembinas);
        });
    }
}