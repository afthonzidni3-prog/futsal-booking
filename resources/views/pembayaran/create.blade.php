@extends('layouts.app')
@section('title', 'Input Pembayaran')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Input Pembayaran Booking</h2>
            <p class="text-xs text-slate-500 mt-1">Catat penerimaan pembayaran DP atau pelunasan tagihan sewa</p>
        </div>
        <a href="{{ route('booking.show', $booking) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Detail</span>
        </a>
    </div>

    <!-- Booking Summary Card -->
    <div class="bg-navy rounded-2xl p-6 text-white mb-6 shadow-md">
        <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-orange">Reservasi #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                <h3 class="text-lg font-bold text-white mt-0.5">{{ $booking->pelanggan->nama }}</h3>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-300">{{ $booking->lapangan->nama }} ({{ $booking->lapangan->cabang->nama ?? '-' }})</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }} • {{ substr($booking->jam_mulai,0,5) }}–{{ substr($booking->jam_selesai,0,5) }} WIB</div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 text-center">
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Tagihan</div>
                <div class="text-base sm:text-lg font-extrabold text-white mt-1">
                    Rp {{ number_format($booking->total_tagihan, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Sudah Masuk</div>
                <div class="text-base sm:text-lg font-extrabold text-emerald-400 mt-1">
                    Rp {{ number_format($booking->totalDibayar(), 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Sisa Tagihan</div>
                <div class="text-base sm:text-lg font-extrabold text-orange mt-1">
                    Rp {{ number_format($booking->sisaTagihan(), 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('pembayaran.store', $booking) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Nominal Pembayaran (Rp) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">
                        Rp
                    </div>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $booking->sisaTagihan()) }}" min="0" step="1" required
                        class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jumlah') border-rose-500 @enderror"
                        placeholder="Contoh: 100000">
                </div>
                <p class="text-xs text-slate-500 mt-1.5">Dapat dibayar sebagian untuk DP (uang muka) atau pelunasan penuh.</p>
                @error('jumlah')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Metode Pembayaran <span class="text-rose-500">*</span></label>
                    <select name="metode" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('metode') border-rose-500 @enderror">
                        <option value="">-- Pilih Metode --</option>
                        <option value="Tunai" {{ old('metode') === 'Tunai' ? 'selected' : '' }}>Tunai / Cash Kasir</option>
                        <option value="Transfer Bank" {{ old('metode') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="QRIS" {{ old('metode') === 'QRIS' ? 'selected' : '' }}>QRIS Statis/Dinamis</option>
                        <option value="OVO" {{ old('metode') === 'OVO' ? 'selected' : '' }}>OVO</option>
                        <option value="GoPay" {{ old('metode') === 'GoPay' ? 'selected' : '' }}>GoPay</option>
                    </select>
                    @error('metode')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Pembayaran <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('tanggal_bayar') border-rose-500 @enderror">
                    @error('tanggal_bayar')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <!-- Auto-Lunas Info Note -->
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-200/60 text-blue-900 text-xs flex items-center gap-2.5">
                <i data-lucide="info" class="w-4 h-4 shrink-0 text-blue-600"></i>
                <span>Jika akumulasi pembayaran mencapai atau melebihi total tagihan, status booking otomatis diperbarui menjadi <strong>Lunas</strong>.</span>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Simpan Pembayaran</span>
                </button>
                <a href="{{ route('booking.show', $booking) }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
