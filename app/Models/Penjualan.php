<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel penjualan produk
class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = ['id_cabang', 'id_produk', 'jumlah', 'total', 'tanggal'];

    protected $casts = ['tanggal' => 'date'];

    // Relasi ke cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
