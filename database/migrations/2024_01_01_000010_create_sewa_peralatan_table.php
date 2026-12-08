<?php
// Migration: membuat tabel sewa_peralatan (relasi booking dengan peralatan yang disewa)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sewa_peralatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_booking')->constrained('booking')->onDelete('cascade');
            $table->foreignId('id_peralatan')->constrained('peralatan')->onDelete('cascade');
            $table->integer('jumlah');                    // Jumlah unit yang disewa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewa_peralatan');
    }
};
