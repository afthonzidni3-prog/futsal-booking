@extends('layouts.app')
@section('title', 'Tambah Cabang')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Tambah Cabang Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Lengkapi informasi untuk menambahkan cabang baru ke sistem</p>
        </div>
        <a href="{{ route('cabang.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('cabang.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Cabang <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('nama') border-rose-500 @enderror"
                    placeholder="Contoh: Cabang Jakarta Selatan">
                @error('nama')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea name="alamat" rows="3" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('alamat') border-rose-500 @enderror"
                    placeholder="Jl. Merdeka No. 10, Jakarta Selatan...">{{ old('alamat') }}</textarea>
                @error('alamat')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all"
                    placeholder="Contoh: 021-87654321 / 08123456789">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Cabang</span>
                </button>
                <a href="{{ route('cabang.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
