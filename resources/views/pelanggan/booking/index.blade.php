@extends('layouts.pelanggan')
@section('title', 'Riwayat Booking Saya')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Riwayat Booking Saya</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar seluruh jadwal lapangan yang pernah Anda pesan</p>
        </div>

        <a href="{{ route('pelanggan.booking.create') }}"
            class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Booking Baru</span>
        </a>
    </div>

    @if($booking->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-14 h-14 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="calendar-x" class="w-7 h-7"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Riwayat Pemesanan</h3>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 mb-6">Pilih lapangan dan jadwal favorit Anda bersama teman-teman sekarang.</p>
        <a href="{{ route('pelanggan.booking.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-2xl font-bold text-xs shadow-md shadow-orange/30 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Pesan Lapangan Sekarang</span>
        </a>
    </div>
    @else
    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-6 w-16">No</th>
                        <th class="py-3.5 px-6">Lapangan & Cabang</th>
                        <th class="py-3.5 px-6">Tanggal Main</th>
                        <th class="py-3.5 px-6">Jam Sewa</th>
                        <th class="py-3.5 px-6 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-6 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($booking as $i => $b)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $booking->firstItem() + $i }}</td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $b->lapangan->nama }}</div>
                            <div class="text-xs text-slate-400">{{ $b->lapangan->cabang->nama ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-800">
                            {{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ substr($b->jam_mulai,0,5) }} – {{ substr($b->jam_selesai,0,5) }}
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
                                <a href="{{ route('pelanggan.booking.show', $b) }}" data-tooltip="Lihat Detail" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('pelanggan.booking.invoice', $b) }}" target="_blank" data-tooltip="Cetak Struk" class="p-2 text-slate-600 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors">
                                    <i data-lucide="printer" class="w-4 h-4"></i>
                                </a>
                                @if($b->status === 'dipesan')
                                <a href="{{ route('pelanggan.booking.bayar', $b) }}" data-tooltip="Bayar Tagihan" class="p-2 text-orange hover:bg-orange/10 rounded-lg transition-colors">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('pelanggan.booking.batal', $b) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" onclick="confirmDelete(this, 'Batalkan Booking', 'Apakah Anda yakin ingin membatalkan jadwal booking ini?')" data-tooltip="Batalkan" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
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

        @if($booking->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $booking->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
