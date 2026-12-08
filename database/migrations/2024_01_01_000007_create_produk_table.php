<?php
// Migration: membuat tabel produk (minuman, snack, dll yang dijual)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');                // Nama produk
            $table->string('kategori');                   // Kategori: minuman, makanan, perlengkapan
            $table->decimal('harga', 10, 2);              // Harga jual
            $table->integer('stok')->default(0);          // Jumlah stok tersedia
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
