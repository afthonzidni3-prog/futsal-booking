<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Peralatan;
use App\Models\Pembayaran;
use App\Models\SewaPeralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Controller untuk portal khusus pelanggan (self-service booking & pembayaran)
class PelangganPortalController extends Controller
{
    // Helper mendapatkan atau menyinkronkan data profil Pelanggan dari User yang login
    private function getPelanggan(): Pelanggan
    {
        $user = Auth::user();

        if ($user->pelanggan) {
            return $user->pelanggan;
        }

        $pelanggan = Pelanggan::where('email', $user->email)->first();
        if ($pelanggan) {
            $pelanggan->update(['user_id' => $user->id]);
            return $pelanggan;
        }

        return Pelanggan::create([
            'user_id' => $user->id,
            'nama'    => $user->name,
            'email'   => $user->email,
            'telepon' => '08123456789',
        ]);
    }

    // Dashboard ringkasan akun pelanggan
    public function dashboard()
    {
        $pelanggan = $this->getPelanggan();

        $totalBooking   = $pelanggan->booking()->count();
        $bookingDipesan = $pelanggan->booking()->where('status', 'dipesan')->count();
        $bookingLunas   = $pelanggan->booking()->where('status', 'lunas')->count();

        $bookingBerikutnya = $pelanggan->booking()
            ->with(['lapangan.cabang'])
            ->where('status', '!=', 'batal')
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->first();

        $bookingTerbaru = $pelanggan->booking()
            ->with(['lapangan.cabang', 'pembayaran'])
            ->latest()
            ->take(5)
            ->get();

        return view('pelanggan.dashboard', compact(
            'pelanggan', 'totalBooking', 'bookingDipesan', 'bookingLunas', 'bookingBerikutnya', 'bookingTerbaru'
        ));
    }

    // Halaman jadwal ketersediaan lapangan per tanggal untuk pelanggan
    public function jadwal(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));

        $lapangan = Lapangan::with([
            'cabang',
            'booking' => function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal)->where('status', '!=', 'batal');
            }
        ])->get();

        return view('pelanggan.jadwal', compact('lapangan', 'tanggal'));
    }

    // Halaman riwayat seluruh booking milik pelanggan yang sedang login
    public function indexBooking()
    {
        $pelanggan = $this->getPelanggan();

        $booking = $pelanggan->booking()
            ->with(['lapangan.cabang', 'pembayaran', 'sewaPeralatan.peralatan'])
            ->latest()
            ->paginate(10);

        return view('pelanggan.booking.index', compact('booking'));
    }

    // Form booking lapangan & sewa alat secara mandiri
    public function createBooking(Request $request)
    {
        $lapangan  = Lapangan::with('cabang')->get();
        $peralatan = Peralatan::where('stok', '>', 0)->get();

        // Parameter bawaan jika datang dari klik halaman jadwal
        $selectedLapanganId = $request->input('lapangan_id');
        $selectedTanggal    = $request->input('tanggal', date('Y-m-d'));

        return view('pelanggan.booking.create', compact('lapangan', 'peralatan', 'selectedLapanganId', 'selectedTanggal'));
    }

    // Simpan booking baru pelanggan dengan DB Transaction
    public function storeBooking(Request $request)
    {
        $request->validate([
            'lapangan_id'        => 'required|exists:lapangan,id',
            'tanggal'            => 'required|date|after_or_equal:today',
            'jam_mulai'          => 'required',
            'jam_selesai'        => 'required|after:jam_mulai',
            'peralatan'          => 'nullable|array',
            'peralatan.*.id'     => 'exists:peralatan,id',
            'peralatan.*.jumlah' => 'integer|min:1',
        ], [
            'lapangan_id.required'  => 'Silakan pilih unit lapangan.',
            'tanggal.required'      => 'Tanggal main wajib diisi.',
            'tanggal.after_or_equal'=> 'Tanggal main tidak boleh sebelum hari ini.',
            'jam_mulai.required'    => 'Jam mulai wajib diisi.',
            'jam_selesai.required'  => 'Jam selesai wajib diisi.',
            'jam_selesai.after'     => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        // Cek bentrok jadwal di lapangan yang sama pada tanggal tersebut
        $bentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal', $request->tanggal)
            ->where('status', '!=', 'batal')
            ->where(function ($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Lapangan telah terpesan pada jam tersebut. Silakan pilih jam atau lapangan lain!'
            ]);
        }

        $pelanggan = $this->getPelanggan();

        try {
            $booking = DB::transaction(function () use ($request, $pelanggan) {
                $lapangan = Lapangan::findOrFail($request->lapangan_id);

                $jamMulai   = strtotime($request->jam_mulai);
                $jamSelesai = strtotime($request->jam_selesai);
                $durasi     = ($jamSelesai - $jamMulai) / 3600;
                $total      = $durasi * $lapangan->harga_per_jam;

                // Hitung biaya sewa alat dan validasi stok
                $sewaItems = [];
                if ($request->peralatan) {
                    foreach ($request->peralatan as $item) {
                        if (empty($item['id']) || empty($item['jumlah'])) continue;

                        $alat = Peralatan::lockForUpdate()->findOrFail($item['id']);

                        if ($alat->stok < $item['jumlah']) {
                            throw new \Exception("Stok {$alat->nama_peralatan} tidak mencukupi. Tersedia: {$alat->stok} unit.");
                        }

                        $total += $alat->harga_sewa * $item['jumlah'];
                        $sewaItems[] = ['alat' => $alat, 'jumlah' => $item['jumlah']];
                    }
                }

                // Buat record booking
                $newBooking = Booking::create([
                    'pelanggan_id'  => $pelanggan->id,
                    'lapangan_id'   => $request->lapangan_id,
                    'tanggal'       => $request->tanggal,
                    'jam_mulai'     => $request->jam_mulai,
                    'jam_selesai'   => $request->jam_selesai,
                    'status'        => 'dipesan',
                    'total_tagihan' => $total,
                ]);

                // Simpan sewa peralatan dan kurangi stok
                foreach ($sewaItems as $sewa) {
                    SewaPeralatan::create([
                        'id_booking'   => $newBooking->id,
                        'id_peralatan' => $sewa['alat']->id,
                        'jumlah'       => $sewa['jumlah'],
                    ]);
                    $sewa['alat']->decrement('stok', $sewa['jumlah']);
                }

                return $newBooking;
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['peralatan' => $e->getMessage()]);
        }

        return redirect()->route('pelanggan.booking.show', $booking)
            ->with('success', 'Reservasi berhasil dibuat! Silakan selesaikan pembayaran untuk mengonfirmasi jadwal Anda.');
    }

    // Detail booking milik pelanggan
    public function showBooking(Booking $booking)
    {
        $pelanggan = $this->getPelanggan();

        // Pastikan hanya pemilik booking yang bisa melihat
        if ($booking->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $booking->load(['pelanggan', 'lapangan.cabang', 'pembayaran', 'sewaPeralatan.peralatan']);

        return view('pelanggan.booking.show', compact('booking'));
    }

    // Form pembayaran oleh pelanggan
    public function bayarBooking(Booking $booking)
    {
        $pelanggan = $this->getPelanggan();

        if ($booking->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($booking->status !== 'dipesan') {
            return redirect()->route('pelanggan.booking.show', $booking)
                ->with('error', 'Booking ini sudah tidak berstatus dipesan.');
        }

        return view('pelanggan.booking.bayar', compact('booking'));
    }

    // Proses simpan pembayaran oleh pelanggan
    public function storeBayar(Request $request, Booking $booking)
    {
        $pelanggan = $this->getPelanggan();

        if ($booking->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'jumlah'        => 'required|numeric|min:1',
            'metode'        => 'required|string',
            'tanggal_bayar' => 'required|date',
        ], [
            'jumlah.required' => 'Nominal pembayaran wajib diisi.',
            'metode.required' => 'Silakan pilih metode pembayaran.',
        ]);

        DB::transaction(function () use ($request, $booking) {
            Pembayaran::create([
                'booking_id'    => $booking->id,
                'jumlah'        => $request->jumlah,
                'metode'        => $request->metode,
                'tanggal_bayar' => $request->tanggal_bayar,
            ]);

            // Cek apakah akumulasi pembayaran sudah lunas
            $totalBayar = $booking->pembayaran()->sum('jumlah') + $request->jumlah;
            if ($totalBayar >= $booking->total_tagihan) {
                $booking->update(['status' => 'lunas']);
            }
        });

        return redirect()->route('pelanggan.booking.show', $booking)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    // Batalkan booking oleh pelanggan (hanya jika masih dipesan)
    public function batalBooking(Booking $booking)
    {
        $pelanggan = $this->getPelanggan();

        if ($booking->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($booking->status !== 'dipesan') {
            return redirect()->route('pelanggan.booking.show', $booking)
                ->with('error', 'Hanya booking berstatus dipesan yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($booking) {
            // Kembalikan stok peralatan yang disewa
            foreach ($booking->sewaPeralatan as $sewa) {
                $sewa->peralatan->increment('stok', $sewa->jumlah);
            }

            $booking->update(['status' => 'batal']);
        });

        return redirect()->route('pelanggan.booking.show', $booking)
            ->with('success', 'Booking berhasil dibatalkan dan stok peralatan telah dikembalikan.');
    }

    // Cetak invoice/struk booking milik pelanggan
    public function invoiceBooking(Booking $booking)
    {
        $pelanggan = $this->getPelanggan();

        if ($booking->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $booking->load(['pelanggan', 'lapangan.cabang', 'pembayaran', 'sewaPeralatan.peralatan']);

        return view('booking.invoice', compact('booking'));
    }
}
