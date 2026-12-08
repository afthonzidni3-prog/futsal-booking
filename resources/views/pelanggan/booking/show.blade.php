@extends('layouts.pelanggan')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('pelanggan.booking.index') }}" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors" title="Kembali ke Riwayat">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Booking #{{ $booking->id }}</h1>
                    @if($booking->status == 'lunas')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            Lunas
                        </span>
                    @elseif($booking->status == 'dipesan')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                            Menunggu Pembayaran
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                            Dibatalkan
                        </span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Dibuat pada {{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d F Y, H:i') }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2">
            @if($booking->status != 'batal')
                <a href="{{ route('pelanggan.booking.invoice', $booking) }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <i data-lucide="printer" class="w-4 h-4 text-gray-500"></i>
                    <span>Cetak Struk</span>
                </a>
            @endif

            @if($booking->status == 'dipesan')
                <button type="button" 
                        onclick="showCancelModal('{{ route('pelanggan.booking.batal', $booking) }}', '{{ $booking->lapangan->nama_lapangan ?? 'Lapangan' }} - {{ \Carbon\Carbon::parse($booking->tanggal)->format('d/m/Y') }}')"
                        class="inline-flex items-center gap-2 px-3.5 py-2 border border-rose-200 rounded-lg text-sm font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                    <span>Batalkan Booking</span>
                </button>

                <a href="{{ route('pelanggan.booking.bayar', $booking) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#F97316] text-white rounded-lg text-sm font-medium hover:bg-orange-600 transition-colors shadow-sm">
                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                    <span>Bayar Sekarang</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Info (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informasi Lapangan & Jadwal -->
            <div class="bg-white rounded-xl border border-gray-200/80 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900">Informasi Jadwal Lapangan</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <span class="text-xs text-gray-500 block mb-1">Lapangan & Arena</span>
                        <p class="text-sm font-semibold text-[#0F2A4A]">{{ $booking->lapangan->nama_lapangan ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $booking->lapangan->cabang->nama_cabang ?? '-' }}</p>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg">
                        <span class="text-xs text-gray-500 block mb-1">Waktu Main</span>
                        <p class="text-sm font-semibold text-gray-900">{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('l, d F Y') }}</p>
                        <p class="text-xs text-gray-600 mt-0.5">Pukul {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} ({{ $booking->durasi }} Jam)</p>
                    </div>
                </div>

                <div class="pt-2">
                    <span class="text-xs text-gray-500 block mb-1">Catatan Pemesan</span>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $booking->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>
            </div>

            <!-- Sewa Peralatan -->
            <div class="bg-white rounded-xl border border-gray-200/80 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900">Peralatan Tambahan yang Disewa</h2>

                @if($booking->sewaPeralatan->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">Nama Alat</th>
                                    <th class="py-3 px-4 font-semibold text-center">Jumlah</th>
                                    <th class="py-3 px-4 font-semibold text-right">Tarif / Jam</th>
                                    <th class="py-3 px-4 font-semibold text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($booking->sewaPeralatan as $sewa)
                                    <tr>
                                        <td class="py-3 px-4 font-medium text-gray-800">{{ $sewa->peralatan->nama_peralatan ?? '-' }}</td>
                                        <td class="py-3 px-4 text-center">{{ $sewa->jumlah }} unit</td>
                                        <td class="py-3 px-4 text-right">Rp {{ number_format($sewa->harga_per_unit, 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-right font-medium text-gray-900">
                                            Rp {{ number_format($sewa->jumlah * $sewa->harga_per_unit * $booking->durasi, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-6 text-sm text-gray-500 bg-gray-50 rounded-lg">
                        Tidak ada peralatan tambahan yang disewa pada pesanan ini.
                    </div>
                @endif
            </div>

            <!-- Riwayat Pembayaran -->
            <div class="bg-white rounded-xl border border-gray-200/80 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-gray-900">Riwayat Pembayaran</h2>
                    @if($booking->status == 'dipesan')
                        <a href="{{ route('pelanggan.booking.bayar', $booking) }}" class="text-xs font-semibold text-[#F97316] hover:underline">
                            + Input Pembayaran
                        </a>
                    @endif
                </div>

                @if($booking->pembayaran->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">Tanggal</th>
                                    <th class="py-3 px-4 font-semibold">Metode</th>
                                    <th class="py-3 px-4 font-semibold text-right">Nominal</th>
                                    <th class="py-3 px-4 font-semibold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($booking->pembayaran as $bayar)
                                    <tr>
                                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($bayar->tanggal_bayar)->translatedFormat('d/m/Y H:i') }}</td>
                                        <td class="py-3 px-4 uppercase text-xs font-medium text-gray-700">{{ $bayar->metode }}</td>
                                        <td class="py-3 px-4 text-right font-medium text-emerald-600">
                                            Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">
                                                Tercatat
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-6 text-sm text-gray-500 bg-gray-50 rounded-lg">
                        Belum ada catatan pembayaran yang diterima.
                    </div>
                @endif
            </div>
        </div>

        <!-- Rincian Biaya Sidebar (1 Col) -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200/80 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">Ringkasan Tagihan</h2>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center text-gray-600">
                        <span>Biaya Lapangan ({{ $booking->durasi }} Jam)</span>
                        <span class="font-medium text-gray-900">
                            Rp {{ number_format($booking->lapangan->tarif_per_jam * $booking->durasi, 0, ',', '.') }}
                        </span>
                    </div>

                    @php
                        $biayaPeralatan = 0;
                        foreach($booking->sewaPeralatan as $sewa) {
                            $biayaPeralatan += ($sewa->jumlah * $sewa->harga_per_unit * $booking->durasi);
                        }
                    @endphp

                    <div class="flex justify-between items-center text-gray-600">
                        <span>Sewa Peralatan</span>
                        <span class="font-medium text-gray-900">
                            Rp {{ number_format($biayaPeralatan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-gray-100 pt-3 flex justify-between items-center text-base font-bold text-[#0F2A4A]">
                        <span>Total Tagihan</span>
                        <span>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                    </div>

                    @php
                        $totalBayar = $booking->pembayaran->sum('jumlah');
                        $sisaTagihan = max(0, $booking->total_harga - $totalBayar);
                    @endphp

                    <div class="flex justify-between items-center text-sm text-gray-600 pt-1">
                        <span>Sudah Dibayar</span>
                        <span class="font-semibold text-emerald-600">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                    </div>

                    <div class="p-3 bg-gray-50 rounded-lg flex justify-between items-center text-sm font-semibold {{ $sisaTagihan > 0 ? 'text-amber-700 bg-amber-50' : 'text-emerald-700 bg-emerald-50' }}">
                        <span>{{ $sisaTagihan > 0 ? 'Sisa Pembayaran' : 'Status' }}</span>
                        <span>{{ $sisaTagihan > 0 ? 'Rp ' . number_format($sisaTagihan, 0, ',', '.') : 'Lunas' }}</span>
                    </div>
                </div>

                @if($booking->status == 'dipesan' && $sisaTagihan > 0)
                    <div class="pt-4 border-t border-gray-100">
                        <a href="{{ route('pelanggan.booking.bayar', $booking) }}" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-navy text-white rounded-lg text-sm font-semibold hover:bg-navy-light transition-colors shadow-sm">
                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                            <span>Bayar Sisa Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Petunjuk Kedatangan -->
            <div class="bg-gray-50 rounded-xl border border-gray-200/60 p-5 text-xs text-gray-600 space-y-2">
                <span class="font-semibold text-gray-800 block text-sm">Petunjuk Lapangan</span>
                <p>1. Harap hadir 10 menit sebelum jadwal pertandingan dimulai.</p>
                <p>2. Tunjukkan struk atau nomor ID Booking ini kepada petugas kasir/lapangan.</p>
                <p>3. Patuhi aturan penggunaan sepatu futsal berstandar di dalam arena.</p>
            </div>
        </div>
    </div>
</div>
@endsection
