@extends('layouts.app')
@section('title', 'Buat Booking Baru')

@section('content')
<div class="max-w-4xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Reservasi Lapangan & Sewa Alat</h2>
            <p class="text-xs text-slate-500 mt-1">Sistem akan secara otomatis memeriksa bentrok jadwal dan ketersediaan peralatan</p>
        </div>
        <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <!-- Error Summary if Bentrok or Stock Fail -->
    @if($errors->has('jam_mulai') || $errors->has('peralatan'))
    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
        <div>
            {{ $errors->first('jam_mulai') ?: $errors->first('peralatan') }}
        </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Pelanggan & Lapangan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pelanggan / Tim <span class="text-rose-500">*</span></label>
                    <select name="pelanggan_id" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('pelanggan_id') border-rose-500 @enderror">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }} ({{ $p->telepon }})
                            </option>
                        @endforeach
                    </select>
                    @error('pelanggan_id')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Lapangan <span class="text-rose-500">*</span></label>
                    <select name="lapangan_id" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('lapangan_id') border-rose-500 @enderror">
                        <option value="">-- Pilih Lapangan --</option>
                        @foreach($lapangan as $l)
                            <option value="{{ $l->id }}" {{ old('lapangan_id') == $l->id ? 'selected' : '' }}>
                                {{ $l->nama }} — {{ $l->cabang->nama }} (Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach
                    </select>
                    @error('lapangan_id')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <!-- Tanggal, Jam Mulai, Jam Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Main <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('tanggal') border-rose-500 @enderror">
                    @error('tanggal')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Mulai <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jam_mulai') border-rose-500 @enderror">
                    @error('jam_mulai')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Selesai <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jam_selesai') border-rose-500 @enderror">
                    @error('jam_selesai')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <!-- Sewa Peralatan Opsional -->
            @if($peralatan->count() > 0)
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <label class="block text-sm font-bold text-slate-900">Sewa Peralatan Tambahan <span class="text-xs font-normal text-slate-500">(Opsional)</span></label>
                        <p class="text-xs text-slate-500">Biaya sewa alat otomatis dijumlahkan ke total tagihan dan stok akan dikurangi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($peralatan as $i => $alat)
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-50 transition-all flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="alat_{{ $alat->id }}"
                                class="w-4 h-4 rounded text-orange focus:ring-orange cursor-pointer"
                                onchange="toggleAlat({{ $alat->id }})">
                            <input type="hidden" name="peralatan[{{ $i }}][id]" value="{{ $alat->id }}" id="alat_id_{{ $alat->id }}">
                            <div>
                                <label for="alat_{{ $alat->id }}" class="text-sm font-semibold text-slate-900 cursor-pointer block">
                                    {{ $alat->nama_peralatan }}
                                </label>
                                <div class="text-xs text-slate-500">
                                    Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}/unit • <span class="text-emerald-600 font-medium">Stok {{ $alat->stok }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quantity Input -->
                        <div class="w-24">
                            <input type="number" name="peralatan[{{ $i }}][jumlah]" id="jumlah_{{ $alat->id }}"
                                min="1" max="{{ $alat->stok }}" value="1" disabled
                                class="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-slate-900 text-xs font-semibold text-center focus:outline-none focus:ring-2 focus:ring-orange transition-all disabled:opacity-40 disabled:bg-slate-100">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Simpan & Kunci Jadwal</span>
                </button>
                <a href="{{ route('booking.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleAlat(id) {
        const checkbox = document.getElementById('alat_' + id);
        const input = document.getElementById('jumlah_' + id);
        input.disabled = !checkbox.checked;
        if (!checkbox.checked) {
            input.value = 1;
        } else {
            input.focus();
        }
    }
</script>
@endpush
@endsection
