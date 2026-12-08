<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Booking;
use Illuminate\Http\Request;

// Controller untuk halaman jadwal ketersediaan lapangan per tanggal
class JadwalController extends Controller
{
    public function index(Request $request)
    {
        // Default ke hari ini jika tidak ada filter
        $tanggal = $request->input('tanggal', date('Y-m-d'));

        // Ambil semua lapangan beserta booking aktif pada tanggal yang dipilih
        $lapangan = Lapangan::with([
            'cabang',
            'booking' => function ($q) use ($tanggal) {
                // Hanya ambil booking yang bukan batal pada tanggal tersebut
                $q->where('tanggal', $tanggal)->where('status', '!=', 'batal');
            }
        ])->get();

        return view('jadwal.index', compact('lapangan', 'tanggal'));
    }
}
