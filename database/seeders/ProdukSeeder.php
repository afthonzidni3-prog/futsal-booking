<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

// Seeder data contoh produk
class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_produk' => 'Air Mineral 600ml',    'kategori' => 'minuman',      'harga' => 5000,  'stok' => 50],
            ['nama_produk' => 'Minuman Isotonik',     'kategori' => 'minuman',      'harga' => 8000,  'stok' => 30],
            ['nama_produk' => 'Teh Botol',            'kategori' => 'minuman',      'harga' => 6000,  'stok' => 40],
            ['nama_produk' => 'Snack Kacang Atom',    'kategori' => 'makanan',      'harga' => 4000,  'stok' => 25],
            ['nama_produk' => 'Kaos Kaki Futsal',     'kategori' => 'perlengkapan', 'harga' => 25000, 'stok' => 15],
            ['nama_produk' => 'Handuk Kecil',         'kategori' => 'perlengkapan', 'harga' => 20000, 'stok' => 10],
        ];

        foreach ($data as $item) {
            Produk::create($item);
        }
    }
}
