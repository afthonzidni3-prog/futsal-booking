@extends('layouts.app')
@section('title', 'Laporan Keuangan & Operasional')

@section('content')
<div class="space-y-8">

    <!-- Header & Period Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Laporan Keuangan & Performa Bisnis</h2>
            <p class="text-xs text-slate-500 mt-1">Rekapitulasi pendapatan cabang, tren bulanan, produk retail terlaris, dan sewa alat</p>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            @php
                $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            @endphp
            <div>
                <select name="bulan" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>{{ $namaBulan[$i] }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <select name="tahun" class="px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                    @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-navy-light text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Filter Laporan</span>
            </button>
        </form>
    </div>

    <!-- Active Period Badge -->
    <div class="flex items-center gap-2 text-sm text-slate-600 font-medium">
        <i data-lucide="calendar" class="w-4 h-4 text-orange"></i>
        <span>Periode Terpilih: <strong class="text-slate-900">{{ $namaBulan[(int)$bulan] ?? $bulan }} {{ $tahun }}</strong></span>
    </div>

    <!-- Section 1: Pendapatan per Cabang -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg text-slate-900 tracking-tight">Pendapatan per Kantor Cabang</h3>
                <p class="text-xs text-slate-500">Omzet reservasi lapangan berstatus lunas pada periode terpilih</p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-navy/10 text-navy flex items-center justify-center">
                <i data-lucide="building-2" class="w-4 h-4"></i>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-4 px-6 w-16">No</th>
                        <th class="py-4 px-6">Nama Cabang</th>
                        <th class="py-4 px-6 text-center">Jumlah Lapangan</th>
                        <th class="py-4 px-6 text-center">Reservasi Lunas</th>
                        <th class="py-4 px-6 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @php $grandTotal = 0; @endphp
                    @forelse($laporan as $i => $row)
                    @php $grandTotal += $row['total_pendapatan']; @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $i + 1 }}</td>
                        <td class="py-4 px-6 font-bold text-slate-900">{{ $row['cabang'] }}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $row['total_lapangan'] }} Unit
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $row['total_booking'] }} Booking
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900">
                            Rp {{ number_format($row['total_pendapatan'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            Tidak ada data transaksi pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                    <tr>
                        <td colspan="4" class="py-4 px-6 text-right text-slate-700 uppercase tracking-wider text-xs">
                            Total Pendapatan Keseluruhan Cabang:
                        </td>
                        <td class="py-4 px-6 text-right text-base text-orange font-extrabold">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Section 2: Pendapatan Bulanan (12 Bulan Terakhir) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg text-slate-900 tracking-tight">Akumulasi Kas Masuk Bulanan (12 Bulan Terakhir)</h3>
                <p class="text-xs text-slate-500">Seluruh uang masuk dari booking dan sewa berdasarkan tanggal transaksi</p>
            </div>
            <div class="w-8 h-8 rounded-lg bg-orange/10 text-orange flex items-center justify-center">
                <i data-lucide="trending-up" class="w-4 h-4"></i>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-4 px-6">Bulan & Tahun</th>
                        <th class="py-4 px-6 text-right">Total Kas Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pendapatanBulanan as $pb)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-semibold text-slate-800">
                            {{ $namaBulan[$pb->bulan] ?? $pb->bulan }} {{ $pb->tahun }}
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-emerald-700">
                            Rp {{ number_format($pb->total, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="py-8 text-center text-slate-400">
                            Belum ada riwayat kas masuk pada 12 bulan terakhir.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 3: 5 Produk Terlaris & Peralatan Paling Sering Disewa Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 5 Produk Terlaris -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 tracking-tight">5 Produk Retail Terlaris</h3>
                    <p class="text-xs text-slate-500">Penjualan produk makanan/minuman terbanyak periode ini</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                            <th class="py-3 px-6">Nama Produk</th>
                            <th class="py-3 px-6 text-center">Unit Terjual</th>
                            <th class="py-3 px-6 text-right">Nilai Penjualan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($produkTerlaris as $pt)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-6 font-bold text-slate-900">{{ $pt->nama_produk }}</td>
                            <td class="py-3.5 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                                    {{ $pt->total_terjual }} pcs
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($pt->total_pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">
                                Belum ada data penjualan produk pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Peralatan Paling Sering Disewa -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 tracking-tight">Peralatan Paling Sering Disewa</h3>
                    <p class="text-xs text-slate-500">Perlengkapan yang paling diminati penyewa lapangan</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                            <th class="py-3 px-6">Nama Peralatan</th>
                            <th class="py-3 px-6 text-right">Frekuensi / Unit Disewa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($peralatanTerlaris as $at)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-6 font-bold text-slate-900">{{ $at->nama_peralatan }}</td>
                            <td class="py-3.5 px-6 text-right">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $at->total_disewa }} Unit
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="py-8 text-center text-slate-400">
                                Belum ada penyewaan peralatan pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
