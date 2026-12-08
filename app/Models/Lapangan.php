<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel lapangan
class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $fillable = ['cabang_id', 'nama', 'jenis', 'harga_per_jam'];

    // Relasi: lapangan milik satu cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    // Relasi: lapangan punya banyak booking
    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
