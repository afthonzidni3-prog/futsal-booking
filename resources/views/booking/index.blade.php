@extends('layouts.app')
@section('title', 'Daftar Booking')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Reservasi Lapangan</h2>
            <p class="text-xs text-slate-500 mt-1">Cari, saring jadwal booking, cek status pembayaran, dan cetak invoice</p>
        </div>
        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Booking Baru</span>
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('booking.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <!-- Search Pelanggan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Cari Pelanggan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all"
                        placeholder="Nama pelanggan...">
                </div>
            </div>

            <!-- Filter Tanggal -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal Main</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Booking</label>
                <select name="status"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                    <option value="">Semua Status</option>
                    <option value="dipesan" {{ request('status') === 'dipesan' ? 'selected' : '' }}>Dipesan (Pending)</option>
                    <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

            <!-- Filter Cabang -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Lokasi Cabang</label>
                <select name="cabang_id"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                    <option value="">Semua Cabang</option>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Actions: Cari & Reset -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy-light text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Terapkan</span>
                </button>
                <a href="{{ route('booking.index') }}" class="px-3 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 text-sm font-semibold transition-all" title="Reset Filter">
                    Reset
                </a>
            </div>
        </form>
    </div>

    @if($booking->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="calendar-x" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Data Booking</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Tidak ditemukan reservasi lapangan yang sesuai. Buat booking baru sekarang untuk pelanggan Anda.</p>
        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Booking Baru</span>
        </a>
    </div>
    @else
    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-4 px-6 w-16">No</th>
                        <th class="py-4 px-6">Pelanggan</th>
                        <th class="py-4 px-6">Lapangan & Cabang</th>
                        <th class="py-4 px-6">Tanggal Main</th>
                        <th class="py-4 px-6">Jam Sewa</th>
                        <th class="py-4 px-6 text-right">Total Tagihan</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($booking as $i => $b)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $booking->firstItem() + $i }}</td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $b->pelanggan->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $b->pelanggan->telepon }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-slate-800">{{ $b->lapangan->nama }}</div>
                            <div class="text-xs text-slate-400">{{ $b->lapangan->cabang->nama ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-800">
                            {{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ substr($b->jam_mulai, 0, 5) }} – {{ substr($b->jam_selesai, 0, 5) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900">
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
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('booking.show', $b) }}" data-tooltip="Detail Booking" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('booking.invoice', $b) }}" target="_blank" data-tooltip="Cetak Invoice" class="p-2 text-slate-600 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors">
                                    <i data-lucide="printer" class="w-4 h-4"></i>
                                </a>
                                @if($b->status === 'dipesan')
                                    <a href="{{ route('pembayaran.create', $b) }}" data-tooltip="Input Pembayaran" class="p-2 text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition-colors">
                                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('booking.batal', $b) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="button" onclick="confirmDelete(this, 'Batalkan Booking', 'Apakah Anda yakin ingin membatalkan booking ini? Stok peralatan yang disewa akan dikembalikan.')" data-tooltip="Batalkan Booking" class="p-2 text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors">
                                            <i data-lucide="ban" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($booking->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $booking->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
