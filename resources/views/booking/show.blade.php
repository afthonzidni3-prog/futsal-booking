@extends('layouts.app')
@section('title', 'Detail Booking #' . $booking->id)

@section('content')
<div class="max-w-5xl space-y-6">

    <!-- Top Navigation & Status Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-navy/10 text-navy flex items-center justify-center font-bold text-lg">
                #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
            </div>
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Detail Reservasi Lapangan</h2>
                    @if($booking->status === 'lunas')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Lunas
                        </span>
                    @elseif($booking->status === 'dipesan')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            Menunggu Pelunasan
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                            Dibatalkan
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $booking->created_at ? $booking->created_at->format('d M Y, H:i') : '-' }} WIB</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('booking.invoice', $booking) }}" target="_blank"
                class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 hover:bg-purple-100 border border-purple-200 px-4 py-2 rounded-xl text-sm font-semibold transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Invoice</span>
            </a>

            @if($booking->status === 'dipesan')
            <a href="{{ route('pembayaran.create', $booking) }}"
                class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-sm hover:shadow transition-all">
                <i data-lucide="credit-card" class="w-4 h-4"></i>
                <span>Input Bayar</span>
            </a>

            <form action="{{ route('booking.batal', $booking) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="button" onclick="confirmDelete(this, 'Batalkan Booking', 'Apakah Anda yakin ingin membatalkan booking ini? Stok peralatan yang disewa akan otomatis dikembalikan ke inventaris.')"
                    data-tooltip="Batalkan Booking" class="inline-flex items-center gap-2 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 px-4 py-2 rounded-xl text-sm font-semibold transition-all">
                    <i data-lucide="ban" class="w-4 h-4"></i>
                    <span>Batalkan</span>
                </button>
            </form>
            @endif

            <a href="{{ route('booking.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-semibold transition-all">
                Kembali
            </a>
        </div>
    </div>

    <!-- Booking Overview Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Customer & Field Info -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">Informasi Penyewa</h3>
            <div>
                <div class="text-sm font-bold text-slate-900">{{ $booking->pelanggan->nama }}</div>
                <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>{{ $booking->pelanggan->telepon }}</span>
                </div>
                @if($booking->pelanggan->email)
                <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>{{ $booking->pelanggan->email }}</span>
                </div>
                @endif
            </div>

            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2 pt-2">Arena & Cabang</h3>
            <div>
                <div class="text-sm font-bold text-slate-900">{{ $booking->lapangan->nama }}</div>
                <div class="text-xs text-slate-600 font-medium">{{ $booking->lapangan->jenis }}</div>
                <div class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                    <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>{{ $booking->lapangan->cabang->nama ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Schedule & Duration Info -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">Waktu Permainan</h3>
            <div>
                <span class="text-xs text-slate-400">Tanggal Main:</span>
                <div class="text-base font-bold text-slate-900 mt-0.5">
                    {{ \Carbon\Carbon::parse($booking->tanggal)->format('l, d F Y') }}
                </div>
            </div>

            <div>
                <span class="text-xs text-slate-400">Jam Sewa:</span>
                <div class="text-base font-bold text-slate-900 mt-0.5 flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4 text-orange"></i>
                    <span>{{ substr($booking->jam_mulai,0,5) }} – {{ substr($booking->jam_selesai,0,5) }} WIB</span>
                </div>
            </div>

            @php
                $durasi = (strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai)) / 3600;
            @endphp
            <div>
                <span class="text-xs text-slate-400">Total Durasi:</span>
                <div class="text-sm font-semibold text-slate-700 mt-0.5">
                    {{ $durasi }} Jam Operasional
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">Ringkasan Biaya</h3>
                <div class="space-y-3 mt-4 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total Tagihan:</span>
                        <span class="font-extrabold text-base text-slate-900">
                            Rp {{ number_format($booking->total_tagihan, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-emerald-700">
                        <span class="text-slate-500">Sudah Dibayar:</span>
                        <span class="font-bold">
                            Rp {{ number_format($booking->totalDibayar(), 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                        <span class="text-slate-700 font-semibold">Sisa Tagihan:</span>
                        <span class="font-extrabold text-base {{ $booking->sisaTagihan() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            Rp {{ number_format($booking->sisaTagihan(), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            @if($booking->sisaTagihan() > 0 && $booking->status === 'dipesan')
            <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200/60 text-amber-800 text-xs flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 shrink-0 text-amber-600"></i>
                <span>Menunggu pelunasan sisa tagihan sebesar Rp {{ number_format($booking->sisaTagihan(), 0, ',', '.') }}</span>
            </div>
            @endif
        </div>
    </div>

    <!-- Rented Equipment Section -->
    @if($booking->sewaPeralatan->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <i data-lucide="shield-check" class="w-4 h-4 text-orange"></i>
                <span>Peralatan yang Disewa</span>
            </h3>
            <span class="text-xs text-slate-500">{{ $booking->sewaPeralatan->count() }} item perlengkapan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3 px-6">Nama Peralatan</th>
                        <th class="py-3 px-6 text-right">Tarif Satuan</th>
                        <th class="py-3 px-6 text-center">Jumlah Disewa</th>
                        <th class="py-3 px-6 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($booking->sewaPeralatan as $sewa)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $sewa->peralatan->nama_peralatan }}</td>
                        <td class="py-3.5 px-6 text-right text-slate-600">Rp {{ number_format($sewa->peralatan->harga_sewa, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-6 text-center font-bold text-slate-800">{{ $sewa->jumlah }} unit</td>
                        <td class="py-3.5 px-6 text-right font-extrabold text-slate-900">
                            Rp {{ number_format($sewa->peralatan->harga_sewa * $sewa->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Payment History Section -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <i data-lucide="receipt" class="w-4 h-4 text-emerald-600"></i>
                <span>Riwayat Pembayaran Booking</span>
            </h3>
            @if($booking->status === 'dipesan')
            <a href="{{ route('pembayaran.create', $booking) }}" class="text-xs font-semibold text-orange hover:text-orange-hover">
                + Tambah Pembayaran
            </a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3 px-6 w-16">No</th>
                        <th class="py-3 px-6">Tanggal Bayar</th>
                        <th class="py-3 px-6">Metode Pembayaran</th>
                        <th class="py-3 px-6 text-right">Nominal Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($booking->pembayaran as $i => $p)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-6 text-slate-400 font-medium">{{ $i + 1 }}</td>
                        <td class="py-3.5 px-6 font-medium text-slate-800">
                            {{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $p->metode }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right font-extrabold text-emerald-700">
                            Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">
                            Belum ada catatan pembayaran yang masuk untuk booking ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
