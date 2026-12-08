<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\SewaPeralatan;

// Seeder data contoh booking + sewa peralatan
class SewaPeralatanSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 1 booking contoh jika belum ada booking
        $booking = Booking::first() ?? Booking::create([
            'pelanggan_id'  => 1,
            'lapangan_id'   => 1,
            'tanggal'       => date('Y-m-d'),
            'jam_mulai'     => '18:00:00',
            'jam_selesai'   => '19:00:00',
            'status'        => 'dipesan',
            'total_tagihan' => 135000, // 100rb lapangan + 15rb bola + 20rb rompi
        ]);

        SewaPeralatan::create(['id_booking' => $booking->id, 'id_peralatan' => 1, 'jumlah' => 1]);
        SewaPeralatan::create(['id_booking' => $booking->id, 'id_peralatan' => 2, 'jumlah' => 1]);
    }
}
