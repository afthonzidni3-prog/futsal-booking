<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lapangan;

// Seeder data contoh lapangan
class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['cabang_id' => 1, 'nama' => 'Lapangan A',     'jenis' => 'Futsal Indoor',   'harga_per_jam' => 100000],
            ['cabang_id' => 1, 'nama' => 'Lapangan B',     'jenis' => 'Futsal Indoor',   'harga_per_jam' => 100000],
            ['cabang_id' => 2, 'nama' => 'Lapangan Utama', 'jenis' => 'Futsal Outdoor',  'harga_per_jam' => 80000],
            ['cabang_id' => 3, 'nama' => 'Lapangan VIP',   'jenis' => 'Futsal Indoor',   'harga_per_jam' => 150000],
        ];

        foreach ($data as $item) {
            Lapangan::create($item);
        }
    }
}
