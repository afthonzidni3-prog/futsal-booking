@extends('layouts.pelanggan')
@section('title', 'Booking Lapangan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-navy tracking-tight">Formulir Booking Lapangan</h1>
            <p class="text-xs text-slate-500 mt-1">Lengkapi data reservasi waktu main dan perlengkapan tambahan yang dibutuhkan</p>
        </div>
        <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-navy inline-flex items-center gap-1.5">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Error Banner for Schedule Clash or Stock Failure -->
    @if($errors->has('jam_mulai') || $errors->has('peralatan'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3">
        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
        <div>{{ $errors->first('jam_mulai') ?: $errors->first('peralatan') }}</div>
    </div>
    @endif

    <form action="{{ route('pelanggan.booking.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Langkah 1: Lapangan & Jadwal -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-7 h-7 rounded-full bg-navy text-white text-xs font-bold flex items-center justify-center">1</div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pilih Lapangan & Waktu Bermain</h2>
                    <p class="text-xs text-slate-400">Pilih arena dan tentukan durasi jam yang diinginkan</p>
                </div>
            </div>

            <!-- Pilih Lapangan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pilihan Lapangan <span class="text-rose-500">*</span></label>
                <select name="lapangan_id" id="lapangan_id" required onchange="calculateEstimate()"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('lapangan_id') border-rose-500 @enderror">
                    <option value="" data-harga="0">-- Pilih Unit Lapangan Futsal --</option>
                    @foreach($lapangan as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga_per_jam }}" {{ (old('lapangan_id', $selectedLapanganId) == $l->id) ? 'selected' : '' }}>
                            {{ $l->nama }} — {{ $l->cabang->nama ?? '-' }} (Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam)
                        </option>
                    @endforeach
                </select>
                @error('lapangan_id')
                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Tanggal -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Main <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $selectedTanggal) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('tanggal') border-rose-500 @enderror">
                    @error('tanggal')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jam Mulai -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Mulai <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', '19:00') }}" required onchange="calculateEstimate()"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jam_mulai') border-rose-500 @enderror">
                    @error('jam_mulai')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jam Selesai -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Selesai <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', '20:00') }}" required onchange="calculateEstimate()"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jam_selesai') border-rose-500 @enderror">
                    @error('jam_selesai')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Langkah 2: Sewa Peralatan (Opsional) -->
        @if($peralatan->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-4">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-7 h-7 rounded-full bg-navy text-white text-xs font-bold flex items-center justify-center">2</div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Sewa Peralatan Tambahan (Opsional)</h2>
                    <p class="text-xs text-slate-400">Centang perlengkapan yang ingin disewa bersama pemesanan lapangan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($peralatan as $i => $alat)
                <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/40 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="alat_{{ $alat->id }}"
                            class="w-4 h-4 rounded text-orange focus:ring-orange cursor-pointer"
                            onchange="toggleAlatPelanggan({{ $alat->id }})">
                        <input type="hidden" name="peralatan[{{ $i }}][id]" value="{{ $alat->id }}">
                        <div>
                            <label for="alat_{{ $alat->id }}" class="text-sm font-semibold text-slate-900 cursor-pointer block leading-tight">
                                {{ $alat->nama_peralatan }}
                            </label>
                            <span class="text-xs text-slate-400">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}/unit</span>
                        </div>
                    </div>

                    <div class="w-20">
                        <input type="number" name="peralatan[{{ $i }}][jumlah]" id="jumlah_{{ $alat->id }}"
                            data-harga="{{ $alat->harga_sewa }}" min="1" max="{{ $alat->stok }}" value="1" disabled oninput="calculateEstimate()"
                            class="w-full px-2 py-1 bg-white border border-slate-300 rounded-lg text-slate-900 text-xs text-center font-bold disabled:opacity-40">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Langkah 3: Estimasi Tagihan & 1 Aksi Utama -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimasi Total Tagihan</span>
                <div id="display_estimasi" class="text-3xl font-extrabold text-navy tracking-tight mt-1">
                    Rp 0
                </div>
                <div class="text-xs text-slate-400 mt-0.5">Dihitung dari durasi sewa lapangan + peralatan</div>
            </div>

            <!-- Single Main Action Button -->
            <div>
                <button type="submit"
                    class="w-full sm:w-auto bg-orange hover:bg-orange-hover text-white font-bold py-3.5 px-8 rounded-2xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Konfirmasi & Buat Booking</span>
                </button>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
    function toggleAlatPelanggan(id) {
        const checkbox = document.getElementById('alat_' + id);
        const input = document.getElementById('jumlah_' + id);
        input.disabled = !checkbox.checked;
        if (!checkbox.checked) {
            input.value = 1;
        }
        calculateEstimate();
    }

    function calculateEstimate() {
        const select = document.getElementById('lapangan_id');
        const selectedOption = select.options[select.selectedIndex];
        const hargaPerJam = parseFloat(selectedOption.getAttribute('data-harga')) || 0;

        const jamMulai = document.getElementById('jam_mulai').value;
        const jamSelesai = document.getElementById('jam_selesai').value;

        let total = 0;

        if (jamMulai && jamSelesai && hargaPerJam > 0) {
            const start = new Date('1970-01-01T' + jamMulai + ':00');
            const end = new Date('1970-01-01T' + jamSelesai + ':00');
            const diffHours = (end - start) / (1000 * 60 * 60);

            if (diffHours > 0) {
                total += diffHours * hargaPerJam;
            }
        }

        // Peralatan
        document.querySelectorAll('input[type="checkbox"][id^="alat_"]:checked').forEach(cb => {
            const id = cb.id.replace('alat_', '');
            const inputJumlah = document.getElementById('jumlah_' + id);
            const hargaSewa = parseFloat(inputJumlah.getAttribute('data-harga')) || 0;
            const jumlah = parseInt(inputJumlah.value) || 1;
            total += hargaSewa * jumlah;
        });

        document.getElementById('display_estimasi').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        calculateEstimate();
    });
</script>
@endpush
@endsection
