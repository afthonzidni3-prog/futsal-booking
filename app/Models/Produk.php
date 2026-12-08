<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel produk
class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['nama_produk', 'kategori', 'harga', 'stok'];

    // Relasi: produk bisa muncul di banyak penjualan
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_produk');
    }
}
