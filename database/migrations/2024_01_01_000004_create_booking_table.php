<?php
// Migration: membuat tabel booking (reservasi lapangan)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            $table->foreignId('lapangan_id')->constrained('lapangan')->onDelete('cascade');
            $table->date('tanggal');           // Tanggal booking
            $table->time('jam_mulai');         // Jam mulai sewa
            $table->time('jam_selesai');       // Jam selesai sewa
            // Status: dipesan=belum bayar, lunas=sudah lunas, batal=dibatalkan
            $table->enum('status', ['dipesan', 'lunas', 'batal'])->default('dipesan');
            $table->decimal('total_tagihan', 10, 2)->default(0); // Dihitung otomatis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
