@extends('layouts.pelanggan')
@section('title', 'Jadwal Ketersediaan Lapangan')

@section('content')
<div class="space-y-6">

    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Ketersediaan Lapangan</h1>
            <p class="text-xs text-slate-500 mt-1">Pilih tanggal untuk melihat jadwal penggunaan lapangan dan slot jam yang masih tersedia</p>
        </div>

        <!-- Date Picker Form -->
        <form method="GET" action="{{ route('pelanggan.jadwal') }}" class="flex items-center gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                class="px-3 py-2 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all shadow-sm">
            <button type="submit" class="bg-navy hover:bg-navy-light text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                Lihat Tanggal
            </button>
            <a href="{{ route('pelanggan.jadwal') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-white text-xs font-semibold">
                Hari Ini
            </a>
        </form>
    </div>

    <!-- Active Date Note -->
    <div class="text-xs text-slate-500 flex items-center gap-2 bg-white px-4 py-2.5 rounded-xl border border-slate-200/80 shadow-sm">
        <i data-lucide="calendar" class="w-4 h-4 text-orange"></i>
        <span>Menampilkan jadwal untuk hari: <strong class="text-slate-900">{{ \Carbon\Carbon::parse($tanggal)->format('l, d F Y') }}</strong></span>
    </div>

    <!-- Fields Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($lapangan as $lap)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <!-- Field Details -->
                <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $lap->nama }}</h3>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $lap->cabang->nama ?? '-' }} • {{ $lap->jenis }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-extrabold text-navy">Rp {{ number_format($lap->harga_per_jam, 0, ',', '.') }}</div>
                        <div class="text-[10px] text-slate-400">per jam</div>
                    </div>
                </div>

                <!-- Hours Breakdown -->
                <div class="space-y-2">
                    @if($lap->booking->isEmpty())
                        <div class="p-6 rounded-xl bg-emerald-50/50 border border-emerald-100 text-center">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 mx-auto flex items-center justify-center mb-1.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div class="text-xs font-bold text-emerald-900">Tersedia Penuh</div>
                            <div class="text-[11px] text-emerald-700 mt-0.5">Semua jam kosong pada tanggal ini</div>
                        </div>
                    @else
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Jam yang Sudah Dipesan:</div>
                        @foreach($lap->booking->sortBy('jam_mulai') as $b)
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full {{ $b->status === 'lunas' ? 'bg-emerald-500' : 'bg-amber-500' }}"></div>
                                <span class="font-bold text-slate-900">{{ substr($b->jam_mulai,0,5) }} – {{ substr($b->jam_selesai,0,5) }} WIB</span>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Terisi</span>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Single Action Button per Card -->
            <div class="pt-5 mt-5 border-t border-slate-100">
                <a href="{{ route('pelanggan.booking.create') }}?lapangan_id={{ $lap->id }}&tanggal={{ $tanggal }}"
                    class="w-full inline-flex items-center justify-center gap-2 bg-orange hover:bg-orange-hover text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-sm transition-all">
                    <span>Pilih & Booking Lapangan</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400">
            Belum ada data lapangan yang terdaftar di sistem.
        </div>
        @endforelse
    </div>

</div>
@endsection
