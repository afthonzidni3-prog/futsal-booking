<?php
// Migration: membuat tabel peralatan yang bisa disewa (bola, rompi, dll)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('peralatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peralatan');             // Nama alat: bola, rompi, shin guard
            $table->decimal('harga_sewa', 10, 2);         // Biaya sewa per unit
            $table->integer('stok')->default(0);          // Jumlah stok tersedia
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peralatan');
    }
};
