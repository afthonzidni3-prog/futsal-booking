<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

// Seeder data contoh pegawai
class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id_cabang' => 1, 'nama' => 'Budi Santoso',  'jabatan' => 'Manajer', 'tanggal_masuk' => '2023-01-10'],
            ['id_cabang' => 1, 'nama' => 'Siti Aminah',   'jabatan' => 'Kasir',   'tanggal_masuk' => '2023-06-15'],
            ['id_cabang' => 2, 'nama' => 'Agus Pratama',  'jabatan' => 'Kasir',   'tanggal_masuk' => '2024-02-01'],
            ['id_cabang' => 3, 'nama' => 'Rudi Hartono',  'jabatan' => 'Teknisi', 'tanggal_masuk' => '2024-05-20'],
        ];

        foreach ($data as $item) {
            Pegawai::create($item);
        }
    }
}
