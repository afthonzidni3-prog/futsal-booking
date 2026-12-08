<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;

// Controller untuk input pembayaran booking
class PembayaranController extends Controller
{
    // Form input pembayaran untuk booking tertentu
    public function create(Booking $booking)
    {
        // Pastikan booking belum lunas/batal sebelum bisa bayar
        if (in_array($booking->status, ['lunas', 'batal'])) {
            return redirect()->route('booking.show', $booking)
                ->with('error', 'Booking ini sudah lunas atau dibatalkan.');
        }

        $booking->load(['lapangan', 'pembayaran']);
        return view('pembayaran.create', compact('booking'));
    }

    // Simpan pembayaran dan cek apakah sudah lunas otomatis
    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'jumlah'        => 'required|numeric|min:1',
            'metode'        => 'required|string|max:50',
            'tanggal_bayar' => 'required|date',
        ]);

        // Simpan record pembayaran baru
        Pembayaran::create([
            'booking_id'    => $booking->id,
            'jumlah'        => $request->jumlah,
            'metode'        => $request->metode,
            'tanggal_bayar' => $request->tanggal_bayar,
        ]);

        // ===== CEK STATUS LUNAS OTOMATIS =====
        // Hitung ulang total yang sudah dibayar (termasuk pembayaran baru)
        $totalDibayar = $booking->pembayaran()->sum('jumlah');

        // Jika total dibayar >= total tagihan, ubah status ke 'lunas'
        if ($totalDibayar >= $booking->total_tagihan) {
            $booking->update(['status' => 'lunas']);
        }

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Pembayaran berhasil disimpan!');
    }
}
