<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Seeder utama - memanggil semua seeder lain
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CabangSeeder::class,
            LapanganSeeder::class,
            PelangganSeeder::class,
            PegawaiSeeder::class,
            ProdukSeeder::class,
            PeralatanSeeder::class,
            PenjualanSeeder::class,
            SewaPeralatanSeeder::class,
        ]);
    }
}
