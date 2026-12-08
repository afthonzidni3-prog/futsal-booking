<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cabang;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

// Controller untuk halaman dashboard/beranda admin
class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data ringkasan statistik
        $totalCabang    = Cabang::count();
        $totalLapangan  = Lapangan::count();
        $totalPelanggan = Pelanggan::count();
        $totalBooking   = Booking::count();

        // Total pendapatan dari seluruh pembayaran
        $totalPendapatan = Pembayaran::sum('jumlah');

        // Total booking lunas, dipesan, & batal
        $bookingLunas   = Booking::where('status', 'lunas')->count();
        $bookingDipesan = Booking::where('status', 'dipesan')->count();
        $bookingBatal   = Booking::where('status', 'batal')->count();

        // 5 booking terbaru untuk ditampilkan di tabel dashboard
        $bookingTerbaru = Booking::with(['pelanggan', 'lapangan.cabang'])
                            ->latest()
                            ->take(6)
                            ->get();

        // Data grafik pendapatan 6 bulan terakhir untuk Chart.js
        $chartLabels = [];
        $chartData   = [];
        $namaBulan   = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $b = $date->month;
            $y = $date->year;

            $chartLabels[] = ($namaBulan[$b] ?? $b) . ' ' . $y;

            $sum = Pembayaran::whereMonth('tanggal_bayar', $b)
                ->whereYear('tanggal_bayar', $y)
                ->sum('jumlah');

            $chartData[] = (float) $sum;
        }

        return view('dashboard', compact(
            'totalCabang', 'totalLapangan', 'totalPelanggan',
            'totalBooking', 'totalPendapatan', 'bookingLunas', 'bookingDipesan', 'bookingBatal',
            'bookingTerbaru', 'chartLabels', 'chartData'
        ));
    }
}
