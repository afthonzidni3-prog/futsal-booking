<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penjualan;

// Seeder data contoh penjualan produk
class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $hariIni = date('Y-m-d');

        $data = [
            ['id_cabang' => 1, 'id_produk' => 1, 'jumlah' => 5, 'total' => 25000, 'tanggal' => $hariIni],
            ['id_cabang' => 1, 'id_produk' => 2, 'jumlah' => 3, 'total' => 24000, 'tanggal' => $hariIni],
            ['id_cabang' => 2, 'id_produk' => 3, 'jumlah' => 4, 'total' => 24000, 'tanggal' => $hariIni],
            ['id_cabang' => 2, 'id_produk' => 5, 'jumlah' => 2, 'total' => 50000, 'tanggal' => $hariIni],
            ['id_cabang' => 3, 'id_produk' => 4, 'jumlah' => 6, 'total' => 24000, 'tanggal' => $hariIni],
        ];

        foreach ($data as $item) {
            Penjualan::create($item);
        }
    }
}
