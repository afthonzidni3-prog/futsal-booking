<?php
// Migration: membuat tabel pegawai (karyawan per cabang)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cabang')->constrained('cabang')->onDelete('cascade');
            $table->string('nama');                       // Nama lengkap pegawai
            $table->string('jabatan');                    // Contoh: kasir, manajer, teknisi
            $table->date('tanggal_masuk');                // Tanggal mulai bekerja
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
