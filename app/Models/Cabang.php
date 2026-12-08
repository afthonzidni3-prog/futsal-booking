<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel cabang
class Cabang extends Model
{
    protected $table = 'cabang';

    // Kolom yang boleh diisi massal (mass assignment)
    protected $fillable = ['nama', 'alamat', 'telepon'];

    // Relasi: satu cabang punya banyak lapangan
    public function lapangan()
    {
        return $this->hasMany(Lapangan::class);
    }

    // Relasi: satu cabang punya banyak pegawai
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_cabang');
    }

    // Relasi: satu cabang punya banyak penjualan
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_cabang');
    }
}
