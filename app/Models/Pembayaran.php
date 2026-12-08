<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel pembayaran
class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['booking_id', 'jumlah', 'metode', 'tanggal_bayar'];

    // Relasi: pembayaran milik satu booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
