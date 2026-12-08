@extends('layouts.pelanggan')

@section('title', 'Bayar Booking #' . $booking->id)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3 pb-4 border-b border-gray-200">
        <a href="{{ route('pelanggan.booking.show', $booking) }}" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors" title="Kembali ke Detail">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Pembayaran Booking #{{ $booking->id }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">Lakukan pembayaran untuk mengonfirmasi jadwal sewa lapangan Anda</p>
        </div>
    </div>

    <!-- Ringkasan Singkat -->
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-gray-200">
            <div>
                <span class="text-xs text-gray-500">Lapangan & Cabang</span>
                <p class="text-sm font-semibold text-[#0F2A4A]">{{ $booking->lapangan->nama_lapangan ?? '-' }} ({{ $booking->lapangan->cabang->nama_cabang ?? '-' }})</p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs text-gray-500">Jadwal Main</span>
                <p class="text-sm font-medium text-gray-800">{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d F Y') }} • {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 text-center pt-1">
            <div class="p-2.5 bg-white rounded-lg border border-gray-200/60">
                <span class="text-xs text-gray-500 block">Total Tagihan</span>
                <span class="text-sm font-semibold text-gray-900">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="p-2.5 bg-white rounded-lg border border-gray-200/60">
                <span class="text-xs text-gray-500 block">Sudah Dibayar</span>
                <span class="text-sm font-semibold text-emerald-600">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
            </div>
            <div class="p-2.5 bg-white rounded-lg border border-gray-200/60">
                <span class="text-xs text-gray-500 block">Sisa Tagihan</span>
                <span class="text-sm font-bold text-amber-600">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Form Pembayaran -->
    <div class="bg-white rounded-xl border border-gray-200/80 p-6">
        <form action="{{ route('pelanggan.booking.bayar.store', $booking) }}" method="POST" class="space-y-5">
            @csrf

            <!-- Nominal Pembayaran -->
            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">
                    Nominal Pembayaran <span class="text-rose-500">*</span>
                </label>
                <div class="relative rounded-lg">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-500 font-semibold text-sm">Rp</span>
                    <input type="number" 
                           id="jumlah" 
                           name="jumlah" 
                           min="1" 
                           max="{{ $sisaTagihan > 0 ? $sisaTagihan : $booking->total_harga }}"
                           value="{{ old('jumlah', $sisaTagihan) }}" 
                           required 
                           class="w-full pl-11 pr-4 py-2.5 text-sm border @error('jumlah') border-rose-300 ring-1 ring-rose-300 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F2A4A] focus:border-transparent font-medium"
                           placeholder="Masukkan nominal bayar">
                </div>
                <p class="text-xs text-gray-500 mt-1">Dapat melakukan pembayaran bertahap (DP) minimal Rp 1 atau langsung lunasi sebesar sisa tagihan.</p>
                @error('jumlah')
                    <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Metode Pembayaran -->
            <div>
                <label for="metode" class="block text-sm font-medium text-gray-700 mb-1">
                    Metode Pembayaran <span class="text-rose-500">*</span>
                </label>
                <select id="metode" 
                        name="metode" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm border @error('metode') border-rose-300 ring-1 ring-rose-300 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F2A4A] focus:border-transparent bg-white">
                    <option value="transfer" {{ old('metode') == 'transfer' ? 'selected' : '' }}>Transfer Bank (BCA / Mandiri / BNI)</option>
                    <option value="qris" {{ old('metode') == 'qris' ? 'selected' : '' }}>QRIS (GoPay / OVO / Dana / ShopeePay)</option>
                    <option value="tunai" {{ old('metode') == 'tunai' ? 'selected' : '' }}>Tunai di Kasir Lapangan</option>
                </select>
                @error('metode')
                    <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Tanggal Pembayaran -->
            <div>
                <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700 mb-1">
                    Waktu Pembayaran <span class="text-rose-500">*</span>
                </label>
                <input type="datetime-local" 
                       id="tanggal_bayar" 
                       name="tanggal_bayar" 
                       value="{{ old('tanggal_bayar', now()->format('Y-m-d\TH:i')) }}" 
                       required 
                       class="w-full px-3.5 py-2.5 text-sm border @error('tanggal_bayar') border-rose-300 ring-1 ring-rose-300 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0F2A4A] focus:border-transparent">
                @error('tanggal_bayar')
                    <p class="text-xs text-rose-600 mt-1.5 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Catatan Rekening Transfer -->
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-900 space-y-1">
                <span class="font-semibold block text-sm">Informasi Rekening Pembayaran</span>
                <p>• Bank BCA: <strong>8920-123-4567</strong> a.n. Futsal Arena Sport</p>
                <p>• Bank Mandiri: <strong>132-00-9876543-1</strong> a.n. Futsal Arena Sport</p>
                <p>• QRIS: Tersedia pemindaian langsung di lokasi atau hubungi WhatsApp kasir.</p>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('pelanggan.booking.show', $booking) }}" class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg text-sm hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#F97316] text-white font-medium rounded-lg text-sm hover:bg-orange-600 transition-colors shadow-sm">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Konfirmasi Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
