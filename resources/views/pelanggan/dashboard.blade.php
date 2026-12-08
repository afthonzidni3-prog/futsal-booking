@extends('layouts.pelanggan')
@section('title', 'Beranda')

@section('hero')
@php $hasHeroImage = file_exists(public_path('images/hero.jpg')); @endphp
<section class="relative w-full h-[320px] sm:h-[420px] overflow-hidden"
    style="{{ !$hasHeroImage ? 'background: linear-gradient(135deg, #0F2A4A 0%, #183B64 100%);' : '' }}">
    @if($hasHeroImage)
        <img src="{{ asset('images/hero.jpg') }}" alt="Lapangan Futsal"
            class="absolute inset-0 w-full h-full object-cover object-center">
        <!-- Gradasi navy hanya di sisi kiri agar teks terbaca, sisi kanan tetap cerah -->
        <div class="absolute inset-0"
            style="background: linear-gradient(90deg, rgba(15, 42, 74, 0.92) 0%, rgba(15, 42, 74, 0.68) 42%, rgba(15, 42, 74, 0.0) 80%);">
        </div>
    @endif

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-end pb-16 sm:pb-20">
        <div class="max-w-xl">
            <span class="text-xs font-bold uppercase tracking-widest text-orange">Selamat Datang</span>
            <h1 class="text-3xl sm:text-[40px] sm:leading-tight font-extrabold text-white tracking-tight mt-1">
                {{ $pelanggan->nama }}
            </h1>
            <p class="text-sm sm:text-base text-slate-200 mt-1.5">
                Kelola jadwal bermain dan status reservasi Anda dengan mudah.
            </p>
            <div class="mt-4">
                <a href="{{ route('pelanggan.booking.create') }}"
                    class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all text-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Booking Lapangan</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="space-y-8 relative z-10 {{ (session('success') || session('error')) ? '' : '-mt-[72px]' }}">

    <!-- Metric Cards + Kartu Booking Berikutnya -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Booking</span>
                <div class="w-10 h-10 rounded-xl bg-navy/10 text-navy flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $totalBooking }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Seluruh reservasi Anda</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Menunggu Bayar</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-amber-600 tracking-tight">{{ $bookingDipesan }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Status booking dipesan</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Sudah Lunas</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-extrabold text-emerald-600 tracking-tight">{{ $bookingLunas }}</div>
                <div class="mt-1 text-xs text-slate-500 font-medium">Siap digunakan bermain</div>
            </div>
        </div>

        <!-- Kartu Booking Berikutnya -->
        <div class="bg-white rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Booking Berikutnya</span>
                <div class="w-10 h-10 rounded-xl bg-orange/10 text-orange flex items-center justify-center">
                    <i data-lucide="calendar-clock" class="w-5 h-5"></i>
                </div>
            </div>
            @if($bookingBerikutnya)
            <div class="mt-4">
                <div class="text-sm font-bold text-slate-900 truncate">{{ $bookingBerikutnya->lapangan->nama ?? '-' }}</div>
                <div class="text-xs text-slate-600 mt-1">
                    {{ \Carbon\Carbon::parse($bookingBerikutnya->tanggal)->translatedFormat('d M Y') }} • {{ substr($bookingBerikutnya->jam_mulai,0,5) }}–{{ substr($bookingBerikutnya->jam_selesai,0,5) }}
                </div>
                <div class="mt-2 flex items-center justify-between">
                    @if($bookingBerikutnya->status === 'lunas')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Lunas</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Dipesan</span>
                    @endif
                    <a href="{{ route('pelanggan.booking.show', $bookingBerikutnya) }}" class="text-xs font-semibold text-navy hover:text-orange">Detail</a>
                </div>
            </div>
            @else
            <div class="mt-4">
                <div class="text-sm font-semibold text-slate-700">Belum ada jadwal</div>
                <div class="mt-1 text-xs text-slate-500">Tidak ada booking aktif mendatang.</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Recent Bookings Section -->
    <div class="bg-white rounded-2xl overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Reservasi Terakhir Saya</h2>
                <p class="text-xs text-slate-400 mt-0.5">Daftar booking lapangan yang baru-baru ini Anda buat</p>
            </div>
            <a href="{{ route('pelanggan.booking.index') }}" class="text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
                Lihat Semua
            </a>
        </div>

        @if($bookingTerbaru->isEmpty())
        <div class="p-12 text-center">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="calendar-x" class="w-6 h-6"></i>
            </div>
            <p class="text-sm font-semibold text-slate-700">Anda belum pernah melakukan booking lapangan</p>
            <p class="text-xs text-slate-400 mt-1">Klik tombol Booking Lapangan di atas untuk mulai memesan.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Lapangan & Cabang</th>
                        <th class="py-3.5 px-6">Waktu Main</th>
                        <th class="py-3.5 px-6 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-6 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($bookingTerbaru as $b)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $b->lapangan->nama }}</div>
                            <div class="text-xs text-slate-400">{{ $b->lapangan->cabang->nama ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</div>
                            <div class="text-xs text-slate-500">{{ substr($b->jam_mulai,0,5) }} – {{ substr($b->jam_selesai,0,5) }} WIB</div>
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
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('pelanggan.booking.show', $b) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition-all">
                                    Detail
                                </a>
                                @if($b->status === 'dipesan')
                                <a href="{{ route('pelanggan.booking.bayar', $b) }}" class="px-3 py-1.5 rounded-lg bg-navy hover:bg-navy-light text-white text-xs font-semibold transition-all">
                                    Bayar
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
@endsection
