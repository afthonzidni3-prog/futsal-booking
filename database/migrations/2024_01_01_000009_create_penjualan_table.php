<?php
// Migration: membuat tabel penjualan produk
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cabang')->constrained('cabang')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk')->onDelete('cascade');
            $table->integer('jumlah');                    // Jumlah unit terjual
            $table->decimal('total', 10, 2);              // Total harga (jumlah x harga saat beli)
            $table->date('tanggal');                      // Tanggal transaksi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
