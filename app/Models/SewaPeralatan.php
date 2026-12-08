<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel sewa_peralatan (pivot booking dan peralatan)
class SewaPeralatan extends Model
{
    protected $table = 'sewa_peralatan';

    protected $fillable = ['id_booking', 'id_peralatan', 'jumlah'];

    // Relasi ke booking
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_booking');
    }

    // Relasi ke peralatan
    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class, 'id_peralatan');
    }
}
