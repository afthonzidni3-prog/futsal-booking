<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Peralatan;
use App\Models\SewaPeralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Controller untuk manajemen booking lapangan (versi baru dengan sewa peralatan)
class BookingController extends Controller
{
    // Daftar semua booking dengan search dan filter
    public function index(Request $request)
    {
        $query = Booking::with(['pelanggan', 'lapangan.cabang']);

        // Filter berdasarkan tanggal
        if ($request->tanggal) {
            $query->where('tanggal', $request->tanggal);
        }

        // Filter berdasarkan status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan cabang (melalui relasi lapangan)
        if ($request->cabang_id) {
            $query->whereHas('lapangan', function ($q) use ($request) {
                $q->where('cabang_id', $request->cabang_id);
            });
        }

        // Search berdasarkan nama pelanggan
        if ($request->search) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        $booking = $query->latest()->paginate(10)->withQueryString();
        $cabang  = \App\Models\Cabang::all(); // Untuk dropdown filter

        return view('booking.index', compact('booking', 'cabang'));
    }

    // Form buat booking baru + pilihan sewa peralatan
    public function create()
    {
        $pelanggan = Pelanggan::all();
        $lapangan  = Lapangan::with('cabang')->get();
        $peralatan = Peralatan::where('stok', '>', 0)->get(); // Hanya yang stoknya ada
        return view('booking.create', compact('pelanggan', 'lapangan', 'peralatan'));
    }

    // Simpan booking baru + sewa peralatan dalam satu transaksi
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'  => 'required|exists:pelanggan,id',
            'lapangan_id'   => 'required|exists:lapangan,id',
            'tanggal'       => 'required|date|after_or_equal:today',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required|after:jam_mulai',
            // Validasi array sewa peralatan (opsional)
            'peralatan'     => 'nullable|array',
            'peralatan.*.id'     => 'exists:peralatan,id',
            'peralatan.*.jumlah' => 'integer|min:1',
        ]);

        // ===== CEK BENTROK JADWAL =====
        $bentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal', $request->tanggal)
            ->where('status', '!=', 'batal')
            ->where(function ($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Lapangan sudah dipesan pada jam tersebut!'
            ]);
        }

        // ===== GUNAKAN TRANSAKSI (booking + sewa peralatan sekaligus) =====
        try {
            DB::transaction(function () use ($request) {
                $lapangan = Lapangan::findOrFail($request->lapangan_id);

                // Hitung total tagihan lapangan
                $jamMulai   = strtotime($request->jam_mulai);
                $jamSelesai = strtotime($request->jam_selesai);
                $durasi     = ($jamSelesai - $jamMulai) / 3600;
                $total      = $durasi * $lapangan->harga_per_jam;

                // Hitung biaya sewa peralatan dan cek stok
                $sewaPesanan = [];
                if ($request->peralatan) {
                    foreach ($request->peralatan as $item) {
                        if (empty($item['id']) || empty($item['jumlah'])) continue;

                        $alat = Peralatan::lockForUpdate()->findOrFail($item['id']);

                        // Tolak jika stok peralatan kurang
                        if ($alat->stok < $item['jumlah']) {
                            throw new \Exception("Stok {$alat->nama_peralatan} tidak cukup. Tersedia: {$alat->stok}");
                        }

                        $total += $alat->harga_sewa * $item['jumlah'];
                        $sewaPesanan[] = ['alat' => $alat, 'jumlah' => $item['jumlah']];
                    }
                }

                // Simpan booking dengan total final (lapangan + peralatan)
                $booking = Booking::create([
                    'pelanggan_id'  => $request->pelanggan_id,
                    'lapangan_id'   => $request->lapangan_id,
                    'tanggal'       => $request->tanggal,
                    'jam_mulai'     => $request->jam_mulai,
                    'jam_selesai'   => $request->jam_selesai,
                    'status'        => 'dipesan',
                    'total_tagihan' => $total,
                ]);

                // Simpan sewa peralatan dan kurangi stok masing-masing
                foreach ($sewaPesanan as $sewa) {
                    SewaPeralatan::create([
                        'id_booking'   => $booking->id,
                        'id_peralatan' => $sewa['alat']->id,
                        'jumlah'       => $sewa['jumlah'],
                    ]);
                    $sewa['alat']->decrement('stok', $sewa['jumlah']);
                }
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['peralatan' => $e->getMessage()]);
        }

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibuat!');
    }

    // Halaman detail booking + riwayat pembayaran + sewa peralatan
    public function show(Booking $booking)
    {
        $booking->load(['pelanggan', 'lapangan.cabang', 'pembayaran', 'sewaPeralatan.peralatan']);
        return view('booking.show', compact('booking'));
    }

    // Batalkan booking: ubah status batal dan kembalikan stok peralatan
    public function batal(Booking $booking)
    {
        // Hanya booking berstatus 'dipesan' yang bisa dibatalkan
        if ($booking->status !== 'dipesan') {
            return redirect()->route('booking.index')
                ->with('error', 'Hanya booking berstatus "dipesan" yang bisa dibatalkan.');
        }

        // Gunakan transaksi: ubah status + kembalikan stok peralatan
        DB::transaction(function () use ($booking) {
            // Kembalikan stok setiap peralatan yang disewa
            foreach ($booking->sewaPeralatan as $sewa) {
                $sewa->peralatan->increment('stok', $sewa->jumlah);
            }

            $booking->update(['status' => 'batal']);
        });

        return redirect()->route('booking.index')->with('success', 'Booking berhasil dibatalkan, stok peralatan dikembalikan!');
    }

    // Halaman cetak invoice/struk booking (siap print)
    public function invoice(Booking $booking)
    {
        $booking->load(['pelanggan', 'lapangan.cabang', 'pembayaran', 'sewaPeralatan.peralatan']);
        return view('booking.invoice', compact('booking'));
    }
}
