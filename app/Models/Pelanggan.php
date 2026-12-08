<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel pelanggan
class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = ['user_id', 'nama', 'telepon', 'email'];

    // Relasi ke User akun login
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: pelanggan punya banyak booking
    public function booking()
    {
        return $this->hasMany(Booking::class);
    }
}
