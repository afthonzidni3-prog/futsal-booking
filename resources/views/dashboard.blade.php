@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    <!-- Top Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total Pendapatan -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pendapatan</span>
                <div class="w-10 h-10 rounded-xl bg-orange/10 text-orange flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <div class="mt-1 flex items-center gap-1.5 text-xs text-emerald-600 font-medium">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                    <span>Akumulasi semua pembayaran</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Booking -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Booking</span>
                <div class="w-10 h-10 rounded-xl bg-navy/10 text-navy flex items-center justify-center">
                    <i data-lucide="calendar-check-2" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    {{ $totalBooking }}
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500 font-medium">
                    <span class="text-emerald-600 font-semibold">{{ $bookingLunas }} lunas</span>
                    <span>•</span>
                    <span class="text-amber-600 font-semibold">{{ $bookingDipesan }} dipesan</span>
                    <span>•</span>
                    <span class="text-rose-600 font-semibold">{{ $bookingBatal }} batal</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Lapangan Aktif -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Unit Lapangan</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    {{ $totalLapangan }}
                </div>
                <div class="mt-1 text-xs text-slate-500 font-medium">
                    Tersebar di {{ $totalCabang }} cabang aktif
                </div>
            </div>
        </div>

        <!-- Card 4: Pelanggan Terdaftar -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Member Pelanggan</span>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    {{ $totalPelanggan }}
                </div>
                <div class="mt-1 text-xs text-slate-500 font-medium">
                    Pelanggan aktif tercatat
                </div>
            </div>
        </div>
    </div>

    <!-- Chart & Quick Summary Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Trend Line Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Tren Pendapatan Bulanan</h2>
                    <p class="text-xs text-slate-500">Statistik penerimaan kas sewa & retail 6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-3 h-3 rounded-full bg-orange"></span>
                    <span class="text-xs font-semibold text-slate-600">Pendapatan (Rp)</span>
                </div>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Operational Status & Fast Links -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight mb-1">Aksi Cepat</h2>
                <p class="text-xs text-slate-500 mb-6">Pintasan operasional harian yang paling sering digunakan</p>

                <div class="space-y-3">
                    <a href="{{ route('booking.create') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-orange hover:bg-orange/5 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-orange/10 text-orange flex items-center justify-center group-hover:bg-orange group-hover:text-white transition-colors">
                                <i data-lucide="calendar-plus" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Reservasi Lapangan</div>
                                <div class="text-xs text-slate-500">Input booking baru & sewa alat</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-orange transition-colors"></i>
                    </a>

                    <a href="{{ route('penjualan.create') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-navy hover:bg-navy/5 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-navy/10 text-navy flex items-center justify-center group-hover:bg-navy group-hover:text-white transition-colors">
                                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Kasir Retail</div>
                                <div class="text-xs text-slate-500">Penjualan minuman & snack</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-navy transition-colors"></i>
                    </a>

                    <a href="{{ route('jadwal.index') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <i data-lucide="calendar-days" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Cek Jadwal Lapangan</div>
                                <div class="text-xs text-slate-500">Ketersediaan jam per tanggal</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors"></i>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="group flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i data-lucide="bar-chart-2" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Rekap Laporan</div>
                                <div class="text-xs text-slate-500">Omzet bulanan & produk terlaris</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 transition-colors"></i>
                    </a>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Status Sistem: <strong class="text-emerald-600">Aktif & Sinkron</strong></span>
                <span class="text-slate-400">{{ date('H:i') }} WIB</span>
            </div>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">Booking Terbaru</h2>
                <p class="text-xs text-slate-500">Aktivitas pemesanan lapangan terbaru yang masuk ke sistem</p>
            </div>
            <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange hover:text-orange-hover transition-colors">
                <span>Lihat Semua Booking</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-4 px-6">Pelanggan</th>
                        <th class="py-4 px-6">Lapangan & Cabang</th>
                        <th class="py-4 px-6">Jadwal Main</th>
                        <th class="py-4 px-6 text-right">Tagihan</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($bookingTerbaru as $b)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6">
                            <div class="font-semibold text-slate-900">{{ $b->pelanggan->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $b->pelanggan->telepon }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-slate-800">{{ $b->lapangan->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $b->lapangan->cabang->nama }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</div>
                            <div class="text-xs text-slate-500">{{ substr($b->jam_mulai,0,5) }} – {{ substr($b->jam_selesai,0,5) }} WIB</div>
                        </td>
                        <td class="py-4 px-6 text-right font-bold text-slate-900">
                            Rp {{ number_format($b->total_tagihan, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($b->status === 'lunas')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Lunas
                                </span>
                            @elseif($b->status === 'dipesan')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Dipesan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    Batal
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('booking.show', $b) }}" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors" title="Detail Booking">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('booking.invoice', $b) }}" target="_blank" class="p-2 text-slate-600 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="Cetak Struk">
                                    <i data-lucide="printer" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i data-lucide="calendar-x" class="w-8 h-8 text-slate-300"></i>
                                <span>Belum ada data reservasi masuk</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const data = {!! json_encode($chartData) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: data,
                    borderColor: '#F97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.08)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#F97316',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0F2A4A',
                        titleFont: { size: 12, family: 'Inter' },
                        bodyFont: { size: 13, family: 'Inter', weight: 'bold' },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                let val = context.raw || 0;
                                return 'Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F1F5F9'
                        },
                        ticks: {
                            font: { family: 'Inter', size: 11 },
                            color: '#64748B',
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value/1000000) + ' Jt';
                                if (value >= 1000) return 'Rp ' + (value/1000) + ' Rb';
                                return 'Rp ' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { family: 'Inter', size: 11 },
                            color: '#64748B'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
