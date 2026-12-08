<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Penjualan;
use App\Models\SewaPeralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Controller laporan: pendapatan, produk terlaris, peralatan terlaris
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter bulan/tahun, default ke bulan ini
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // ===== LAPORAN PENDAPATAN PER CABANG =====
        $cabang = Cabang::with(['lapangan.booking.pembayaran' => function ($query) use ($bulan, $tahun) {
            $query->whereMonth('tanggal_bayar', $bulan)->whereYear('tanggal_bayar', $tahun);
        }])->get();

        $laporan = $cabang->map(function ($c) {
            $totalPendapatan = 0;
            $totalBooking    = 0;

            foreach ($c->lapangan as $lap) {
                foreach ($lap->booking as $b) {
                    if ($b->status === 'lunas') {
                        $totalPendapatan += $b->pembayaran->sum('jumlah');
                        $totalBooking++;
                    }
                }
            }

            return [
                'cabang'           => $c->nama,
                'total_lapangan'   => $c->lapangan->count(),
                'total_booking'    => $totalBooking,
                'total_pendapatan' => $totalPendapatan,
            ];
        });

        // ===== PENDAPATAN PER BULAN (12 bulan terakhir) =====
        $pendapatanBulanan = DB::table('pembayaran')
            ->selectRaw('YEAR(tanggal_bayar) as tahun, MONTH(tanggal_bayar) as bulan, SUM(jumlah) as total')
            ->whereRaw('tanggal_bayar >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)')
            ->groupByRaw('YEAR(tanggal_bayar), MONTH(tanggal_bayar)')
            ->orderByRaw('YEAR(tanggal_bayar), MONTH(tanggal_bayar)')
            ->get();

        // ===== 5 PRODUK TERLARIS =====
        $produkTerlaris = DB::table('penjualan')
            ->join('produk', 'penjualan.id_produk', '=', 'produk.id')
            ->selectRaw('produk.nama_produk, SUM(penjualan.jumlah) as total_terjual, SUM(penjualan.total) as total_pendapatan')
            ->whereMonth('penjualan.tanggal', $bulan)
            ->whereYear('penjualan.tanggal', $tahun)
            ->groupBy('produk.id', 'produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // ===== PERALATAN PALING SERING DISEWA =====
        $peralatanTerlaris = DB::table('sewa_peralatan')
            ->join('peralatan', 'sewa_peralatan.id_peralatan', '=', 'peralatan.id')
            ->join('booking', 'sewa_peralatan.id_booking', '=', 'booking.id')
            ->selectRaw('peralatan.nama_peralatan, SUM(sewa_peralatan.jumlah) as total_disewa')
            ->whereMonth('booking.tanggal', $bulan)
            ->whereYear('booking.tanggal', $tahun)
            ->groupBy('peralatan.id', 'peralatan.nama_peralatan')
            ->orderByDesc('total_disewa')
            ->limit(5)
            ->get();

        return view('laporan.index', compact(
            'laporan', 'bulan', 'tahun',
            'pendapatanBulanan', 'produkTerlaris', 'peralatanTerlaris'
        ));
    }
}
