@extends('layouts.app')
@section('title', 'Input Penjualan')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Input Transaksi Penjualan</h2>
            <p class="text-xs text-slate-500 mt-1">Catat penjualan produk di kasir. Stok akan otomatis berkurang.</p>
        </div>
        <a href="{{ route('penjualan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat</span>
        </a>
    </div>

    <!-- Error message if stock insufficient -->
    @if($errors->has('jumlah'))
    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
        <div>{{ $errors->first('jumlah') }}</div>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('penjualan.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Cabang Penjualan <span class="text-rose-500">*</span></label>
                <select name="id_cabang" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('id_cabang') border-rose-500 @enderror">
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($cabang as $c)
                        <option value="{{ $c->id }}" {{ old('id_cabang') == $c->id ? 'selected' : '' }}>
                            {{ $c->nama }}
                        </option>
                    @endforeach
                </select>
                @error('id_cabang')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Produk <span class="text-rose-500">*</span></label>
                <select name="id_produk" id="select_produk" required onchange="updateSubtotal()"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('id_produk') border-rose-500 @enderror">
                    <option value="" data-harga="0">-- Pilih Produk (Hanya Produk dengan Stok) --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" data-stok="{{ $p->stok }}" {{ old('id_produk') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_produk }} — Rp {{ number_format($p->harga, 0, ',', '.') }} (Tersedia: {{ $p->stok }} pcs)
                        </option>
                    @endforeach
                </select>
                @error('id_produk')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Unit <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah" id="input_jumlah" value="{{ old('jumlah', 1) }}" min="1" required oninput="updateSubtotal()"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('jumlah') border-rose-500 @enderror">
                    @error('jumlah')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('tanggal') border-rose-500 @enderror">
                    @error('tanggal')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <!-- Estimasi Total Box -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-500">Estimasi Total Bayar</span>
                    <div class="text-xs text-slate-400">Dihitung otomatis berdasarkan harga produk</div>
                </div>
                <div class="text-xl font-extrabold text-navy" id="estimasi_total">
                    Rp 0
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan & Potong Stok</span>
                </button>
                <a href="{{ route('penjualan.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateSubtotal() {
        const select = document.getElementById('select_produk');
        const jumlah = parseInt(document.getElementById('input_jumlah').value) || 0;
        const selectedOption = select.options[select.selectedIndex];
        const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
        const total = harga * jumlah;

        document.getElementById('estimasi_total').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateSubtotal();
    });
</script>
@endpush
@endsection
