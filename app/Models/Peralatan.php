<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel peralatan yang bisa disewa
class Peralatan extends Model
{
    protected $table = 'peralatan';

    protected $fillable = ['nama_peralatan', 'harga_sewa', 'stok'];

    // Relasi: peralatan bisa disewa di banyak booking
    public function sewaPeralatan()
    {
        return $this->hasMany(SewaPeralatan::class, 'id_peralatan');
    }
}
