<?php
// Migration: membuat tabel lapangan (court)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang')->onDelete('cascade');
            $table->string('nama');                    // Nama lapangan (Lapangan A, B, dst.)
            $table->string('jenis')->default('futsal'); // Jenis: futsal, mini soccer, dll.
            $table->decimal('harga_per_jam', 10, 2);  // Harga sewa per jam
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
