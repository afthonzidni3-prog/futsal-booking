<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;

// Seeder akun default: 1 Admin dan 1 Pelanggan
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name'       => 'Administrator',
            'email'      => 'admin@futsal.com',
            'password'   => Hash::make('password123'),
            'role'       => 'admin',
        ]);

        // 2. Akun Pelanggan Contoh
        $userPelanggan = User::create([
            'name'       => 'Budi Pelanggan',
            'email'      => 'pelanggan@futsal.com',
            'password'   => Hash::make('password123'),
            'role'       => 'pelanggan',
        ]);

        // Hubungkan ke data pelanggan
        Pelanggan::create([
            'user_id' => $userPelanggan->id,
            'nama'    => 'Budi Pelanggan',
            'telepon' => '081234567890',
            'email'   => 'pelanggan@futsal.com',
        ]);
    }
}
