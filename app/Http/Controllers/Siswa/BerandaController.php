<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use App\Models\Pendaftaran;
use Illuminate\Http\Request; // ✅ Ditambahkan untuk update profil

class BerandaController extends Controller
{
    public function index()
    {
        // Ambil 6 ekstrakurikuler aktif pertama
        $ekskuls = Ekstrakurikuler::where('status', 'aktif')
            ->latest()
            ->paginate(6);

        // Cek apakah masih ada data berikutnya
        $hasMore = $ekskuls->hasMorePages();

        return view('student.beranda', compact('ekskuls', 'hasMore'));
    }

    public function pendaftaranSaya()
    {
        $user = auth()->user();
        $siswa = $user->memberSiswa;

        // Ambil data pendaftaran milik siswa yang login
        $pendaftarans = Pendaftaran::with(['ekstrakurikuler'])
            ->where('member_id', $siswa->id)
            ->latest()
            ->get();

        return view('student.pendaftaran-saya', compact('pendaftarans'));
    }

    public function profil()
    {
        $user = auth()->user();
        $siswa = $user->memberSiswa;

        if (!$siswa) {
            return redirect()->route('student.beranda')
                ->withErrors(['msg' => 'Profil siswa tidak ditemukan.']);
        }

        return view('student.profil', compact('siswa'));
    }

    // ✅ METHOD BARU UNTUK MENYIMPAN PERUBAHAN PROFIL
    public function updateProfil(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'phone_number' => 'required|string|max:20',
        ], [
            'phone_number.required' => 'Nomor HP wajib diisi.',
            'phone_number.max' => 'Nomor HP maksimal 20 karakter.'
        ]);

        // 2. Ambil data siswa yang sedang login
        $siswa = auth()->user()->memberSiswa;

        if (!$siswa) {
            return back()->withErrors(['msg' => 'Profil siswa tidak ditemukan.']);
        }

        // 3. Update data ke database
        $siswa->update([
            'no_hp' => $request->phone_number
        ]);

        // 4. Redirect kembali dengan pesan sukses
        return redirect()->route('student.profil')->with('success', 'Nomor HP berhasil diperbarui!');
    }

    public function pengumumanSaya()
    {
        $user = auth()->user();
        $siswa = $user->memberSiswa;

        if (!$siswa) {
            return redirect()->route('student.beranda')
                ->withErrors(['msg' => 'Profil siswa tidak ditemukan.']);
        }

        // 1. Ambil ID ekskul yang diikuti siswa ini
        $pendaftarans = \App\Models\Pendaftaran::where('member_id', $siswa->id)->get();

        $ekskulIds = $pendaftarans->pluck('ekstrakurikuler_id');

        // 2. Ambil ID ekskul yang statusnya DITERIMA
        $diterimaEkskulIds = $pendaftarans
            ->where('status', 'diterima')
            ->pluck('ekstrakurikuler_id');

        // 3. Ambil pengumuman
        $pengumumans = \App\Models\Pengumuman::with('ekstrakurikuler')
            ->where(function ($query) use ($siswa, $ekskulIds) {
                $query->whereHas('peserta', function ($q) use ($siswa) {
                    $q->where('nisn', $siswa->nisn);
                })->orWhereIn('ekstrakurikuler_id', $ekskulIds);
            })
            ->latest()
            ->get();

        // 4. Ambil jadwal latihan khusus ekskul yang diterima
        $jadwalLatihans = \App\Models\JadwalLatihan::with('ekstrakurikuler')
            ->whereIn('ekstrakurikuler_id', $diterimaEkskulIds)
            ->get();

        return view('student.pengumuman-saya', compact(
            'pengumumans',
            'jadwalLatihans'
        ));
    }

        // Tampilkan halaman form ganti password siswa
    public function showGantiPassword()
    {
        return view('student.ganti-password');
    }

    // Proses simpan password baru siswa
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed', // 'confirmed' otomatis mengecek new_password_confirmation
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();

        // Cek apakah password lama cocok
        if (!\Hash::check($request->current_password, $user->kata_sandi)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        // Simpan password baru
        $user->update([
            'kata_sandi' => \Hash::make($request->new_password)
        ]);

        return redirect()->route('student.profil')->with('success', 'Password berhasil diperbarui!');
    }
}