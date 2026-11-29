<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('member_siswa', function (Blueprint $table) {
        // Mengubah kolom pengguna_id agar boleh kosong (nullable)
        $table->foreignId('pengguna_id')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('member_siswa', function (Blueprint $table) {
        $table->foreignId('pengguna_id')->nullable(false)->change();
    });
}
};
