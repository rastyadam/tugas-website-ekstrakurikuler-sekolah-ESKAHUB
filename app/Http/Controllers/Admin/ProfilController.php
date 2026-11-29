<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('admin.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email,' . $user->id,
            // 'username' => 'required|string|max:255|unique:pengguna,username,' . $user->id,
        ]);

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            // 'username' => $request->username,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

     public function updatePassword(Request $request)
    {
        $request->validate([
            'kata_sandi_lama' => 'required',
            'kata_sandi'      => 'required|min:8|confirmed', // 'confirmed' otomatis cek kata_sandi_confirmation
        ], [
            'kata_sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'kata_sandi.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi.min' => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = auth()->user();

        // Cek apakah password lama cocok dengan yang ada di database
        if (!\Hash::check($request->kata_sandi_lama, $user->kata_sandi)) {
            return back()->withErrors(['kata_sandi_lama' => 'Kata sandi saat ini salah.']);
        }

        // Update password baru
        $user->update([
            'kata_sandi' => \Hash::make($request->kata_sandi),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui!');
    }
}