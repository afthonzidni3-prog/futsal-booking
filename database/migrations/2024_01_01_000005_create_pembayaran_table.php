<?php
// Migration: membuat tabel pembayaran (payment records)
// Satu booking bisa punya banyak pembayaran (DP + pelunasan)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->onDelete('cascade');
            $table->decimal('jumlah', 10, 2);         // Jumlah yang dibayarkan
            $table->string('metode');                  // Metode: tunai, transfer, QRIS, dll.
            $table->date('tanggal_bayar');             // Tanggal pembayaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
