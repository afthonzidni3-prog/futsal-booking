<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabang;

// Seeder data contoh cabang
class CabangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Cabang Pusat',   'alamat' => 'Jl. Merdeka No. 1, Jakarta',           'telepon' => '021-1234567'],
            ['nama' => 'Cabang Selatan', 'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan', 'telepon' => '021-7654321'],
            ['nama' => 'Cabang Timur',   'alamat' => 'Jl. Ahmad Yani No. 10, Jakarta Timur', 'telepon' => '021-9876543'],
        ];

        foreach ($data as $item) {
            Cabang::create($item);
        }
    }
}
