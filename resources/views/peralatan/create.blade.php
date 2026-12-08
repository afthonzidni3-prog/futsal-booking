@extends('layouts.app')
@section('title', 'Tambah Peralatan')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Tambah Peralatan Sewa</h2>
            <p class="text-xs text-slate-500 mt-1">Daftarkan item perlengkapan baru untuk disewakan kepada pemain</p>
        </div>
        <a href="{{ route('peralatan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('peralatan.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Peralatan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_peralatan" value="{{ old('nama_peralatan') }}" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('nama_peralatan') border-rose-500 @enderror"
                    placeholder="Contoh: Bola Futsal FIFA Approved / Rompi 1 Set (10 pcs)">
                @error('nama_peralatan')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Sewa per Unit (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga_sewa" value="{{ old('harga_sewa') }}" min="0" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('harga_sewa') border-rose-500 @enderror"
                        placeholder="Contoh: 15000">
                    @error('harga_sewa')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Stok Tersedia <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('stok') border-rose-500 @enderror"
                        placeholder="Contoh: 10">
                    @error('stok')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Peralatan</span>
                </button>
                <a href="{{ route('peralatan.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
