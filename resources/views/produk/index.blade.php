@extends('layouts.app')
@section('title', 'Data Produk Retail')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Katalog Produk & Stok Retail</h2>
            <p class="text-xs text-slate-500 mt-1">Daftar minuman, snack, dan perlengkapan futsal yang dijual</p>
        </div>
        <a href="{{ route('produk.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    @if($produk->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="package" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Data Produk</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Mulai masukkan item minuman, snack, atau jersey ke dalam katalog kasir untuk dijual kepada pengunjung.</p>
        <a href="{{ route('produk.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Produk Pertama</span>
        </a>
    </div>
    @else
    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="py-4 px-6 w-16">No</th>
                        <th class="py-4 px-6">Nama Produk</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6 text-right">Harga Jual</th>
                        <th class="py-4 px-6 text-center">Sisa Stok</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($produk as $i => $p)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $produk->firstItem() + $i }}</td>
                        <td class="py-4 px-6 font-bold text-slate-900">{{ $p->nama_produk }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                {{ ucfirst($p->kategori) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            @if($p->stok > 10)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $p->stok }} unit
                                </span>
                            @elseif($p->stok > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $p->stok }} unit (Menipis)
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Habis (0)
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('produk.edit', $p) }}" data-tooltip="Edit Produk" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('produk.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this, 'Hapus Produk', 'Apakah Anda yakin ingin menghapus produk {{ $p->nama_produk }}?')" data-tooltip="Hapus Produk" class="p-2 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($produk->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $produk->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
