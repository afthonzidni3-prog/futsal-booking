<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel pegawai
class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['id_cabang', 'nama', 'jabatan', 'tanggal_masuk'];

    // Cast tanggal agar bisa diformat langsung
    protected $casts = ['tanggal_masuk' => 'date'];

    // Relasi: pegawai bekerja di satu cabang
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }
}
