<?php

namespace App\Imports;

use App\Models\MemberSiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Database\Eloquent\Model;

class SiswaImport implements ToModel, WithHeadingRow, WithStartRow
{
    public function startRow(): int
    {
        return 1;
    }

    public function model(array $row): ?Model
    {
        \Log::info('Isi Baris Excel:', $row);

        // Cek NISN biar nggak dobel
        $exists = MemberSiswa::where('nisn', $row['nisn'])->exists();
        if ($exists) {
            return null;
        }

        // Hanya simpan master data — TANPA membuat Pengguna
        // pengguna_id dibiarkan NULL sampai siswa registrasi sendiri
        return new MemberSiswa([
            'pengguna_id'   => null,
            'nisn'          => $row['nisn'],
            'nama'          => $row['nama'],
            'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
            'email'         => $row['email'] ?? null,
            'no_hp'         => $row['no_hp'] ?? null,
            'kelas'         => $row['kelas'],
            'jurusan'       => $row['jurusan'],
        ]);
    }
}