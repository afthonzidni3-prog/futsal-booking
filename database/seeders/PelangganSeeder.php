<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

// Seeder data contoh pelanggan
class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso', 'telepon' => '08123456789', 'email' => 'budi@email.com'],
            ['nama' => 'Siti Rahayu', 'telepon' => '08987654321',  'email' => 'siti@email.com'],
            ['nama' => 'Ahmad Fauzi', 'telepon' => '08567890123',  'email' => null],
        ];

        foreach ($data as $item) {
            Pelanggan::create($item);
        }
    }
}
