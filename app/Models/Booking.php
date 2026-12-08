<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel booking
class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'pelanggan_id', 'lapangan_id', 'tanggal',
        'jam_mulai', 'jam_selesai', 'status', 'total_tagihan'
    ];

    // Relasi ke pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi ke lapangan
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    // Relasi ke pembayaran (bisa banyak: DP + pelunasan)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Helper: total yang sudah dibayar
    public function totalDibayar()
    {
        return $this->pembayaran->sum('jumlah');
    }

    // Helper: sisa tagihan yang belum dibayar
    public function sisaTagihan()
    {
        return $this->total_tagihan - $this->totalDibayar();
    }

    // Relasi ke sewa peralatan (bisa banyak per booking)
    public function sewaPeralatan()
    {
        return $this->hasMany(SewaPeralatan::class, 'id_booking');
    }
}
