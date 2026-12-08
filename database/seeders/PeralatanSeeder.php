<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peralatan;

// Seeder data contoh peralatan sewa
class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_peralatan' => 'Bola Futsal',        'harga_sewa' => 15000, 'stok' => 10],
            ['nama_peralatan' => 'Rompi Tim (1 Set)',  'harga_sewa' => 20000, 'stok' => 8],
            ['nama_peralatan' => 'Sarung Tangan Kiper','harga_sewa' => 15000, 'stok' => 5],
            ['nama_peralatan' => 'Sepatu Futsal',      'harga_sewa' => 25000, 'stok' => 12],
        ];

        foreach ($data as $item) {
            Peralatan::create($item);
        }
    }
}
