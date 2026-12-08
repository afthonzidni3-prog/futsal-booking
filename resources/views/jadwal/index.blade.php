@extends('layouts.app')
@section('title', 'Jadwal Ketersediaan Lapangan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Date Picker -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Ketersediaan Jadwal Lapangan</h2>
            <p class="text-xs text-slate-500 mt-1">Cek slot waktu kosong atau terisi untuk menghindari bentrok jadwal reservasi</p>
        </div>
        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Booking Lapangan</span>
        </a>
    </div>

    <!-- Date Filter Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('jadwal.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-64">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
            </div>

            <div class="flex items-center gap-2 pt-5">
                <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-navy-light text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    <span>Tampilkan Jadwal</span>
                </button>
                <a href="{{ route('jadwal.index') }}" class="text-sm text-slate-500 hover:text-slate-800 px-3 py-2">
                    Hari Ini
                </a>
            </div>
        </form>
    </div>

    <!-- Active Date Indicator -->
    <div class="flex items-center gap-2 text-sm text-slate-600 font-medium">
        <i data-lucide="calendar-check" class="w-4 h-4 text-orange"></i>
        <span>Menampilkan ketersediaan lapangan untuk tanggal: <strong class="text-slate-900">{{ \Carbon\Carbon::parse($tanggal)->format('l, d F Y') }}</strong></span>
    </div>

    <!-- Fields Grid Schedule -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($lapangan as $lap)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <!-- Card Header -->
                <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900 tracking-tight">{{ $lap->nama }}</h3>
                        <div class="text-xs text-slate-500 flex items-center gap-1.5 mt-0.5">
                            <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span>{{ $lap->cabang->nama ?? '-' }}</span>
                        </div>
                        <div class="text-xs text-slate-600 font-medium mt-1">
                            {{ $lap->jenis }} • Rp {{ number_format($lap->harga_per_jam, 0, ',', '.') }}/jam
                        </div>
                    </div>

                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $lap->booking->isEmpty() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $lap->booking->count() }} Booking
                    </span>
                </div>

                <!-- Schedule Slots List -->
                <div class="space-y-2.5">
                    @if($lap->booking->isEmpty())
                        <div class="p-6 rounded-xl bg-emerald-50/60 border border-emerald-200/60 text-center">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 mx-auto flex items-center justify-center mb-1.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <div class="text-xs font-bold text-emerald-900">Tersedia Sepanjang Hari</div>
                            <div class="text-[11px] text-emerald-700 mt-0.5">Belum ada booking masuk pada tanggal ini</div>
                        </div>
                    @else
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Slot Terisi:</div>
                        @foreach($lap->booking->sortBy('jam_mulai') as $b)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 hover:bg-slate-100/60 transition-colors">
                            <div class="flex items-center gap-2.5">
                                <div class="w-2.5 h-2.5 rounded-full {{ $b->status === 'lunas' ? 'bg-emerald-500' : 'bg-amber-500' }}"></div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">
                                        {{ substr($b->jam_mulai, 0, 5) }} – {{ substr($b->jam_selesai, 0, 5) }} WIB
                                    </div>
                                    <div class="text-[11px] text-slate-500 truncate max-w-[150px]">
                                        {{ $b->pelanggan->nama }}
                                    </div>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md {{ $b->status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $b->status }}
                            </span>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Card Bottom Action -->
            <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Siap digunakan</span>
                <a href="{{ route('booking.create') }}?lapangan_id={{ $lap->id }}&tanggal={{ $tanggal }}" class="text-xs font-semibold text-orange hover:text-orange-hover inline-flex items-center gap-1">
                    <span>Pesan Lapangan Ini</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400">
            Belum ada unit lapangan yang terdaftar.
        </div>
        @endforelse
    </div>

</div>
@endsection
