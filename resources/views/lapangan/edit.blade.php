@extends('layouts.app')
@section('title', 'Edit Lapangan')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Edit Data Lapangan</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui konfigurasi lapangan: {{ $lapangan->nama }}</p>
        </div>
        <a href="{{ route('lapangan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-navy transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('lapangan.update', $lapangan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Cabang <span class="text-rose-500">*</span></label>
                <select name="cabang_id" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('cabang_id') border-rose-500 @enderror">
                    @foreach($cabang as $c)
                        <option value="{{ $c->id }}" {{ old('cabang_id', $lapangan->cabang_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->nama }}
                        </option>
                    @endforeach
                </select>
                @error('cabang_id')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lapangan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $lapangan->nama) }}" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('nama') border-rose-500 @enderror">
                @error('nama')
                <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Lapangan <span class="text-rose-500">*</span></label>
                    <select name="jenis" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                        @foreach(['Futsal Indoor', 'Futsal Outdoor', 'Mini Soccer'] as $j)
                            <option value="{{ $j }}" {{ old('jenis', $lapangan->jenis) === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Sewa per Jam (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}" min="0" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('harga_per_jam') border-rose-500 @enderror">
                    @error('harga_per_jam')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
                <button type="submit" class="bg-orange hover:bg-orange-hover text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all text-sm inline-flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Perbarui Lapangan</span>
                </button>
                <a href="{{ route('lapangan.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
