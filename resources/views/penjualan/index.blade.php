@extends('layouts.app')
@section('title', 'Penjualan Retail')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Riwayat Penjualan Retail</h2>
            <p class="text-xs text-slate-500 mt-1">Catatan transaksi penjualan minuman, snack, dan perlengkapan di kasir cabang</p>
        </div>
        <a href="{{ route('penjualan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            <span>Input Penjualan Baru</span>
        </a>
    </div>

    @if($penjualan->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="shopping-bag" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Transaksi Penjualan</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Mulai catat transaksi penjualan produk minuman atau perlengkapan dari kasir cabang Anda.</p>
        <a href="{{ route('penjualan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            <span>Input Penjualan Pertama</span>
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
                        <th class="py-4 px-6">Tanggal Transaksi</th>
                        <th class="py-4 px-6">Nama Produk</th>
                        <th class="py-4 px-6">Cabang Kasir</th>
                        <th class="py-4 px-6 text-center">Jumlah Beli</th>
                        <th class="py-4 px-6 text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($penjualan as $i => $j)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $penjualan->firstItem() + $i }}</td>
                        <td class="py-4 px-6 font-medium text-slate-800">
                            {{ $j->tanggal ? $j->tanggal->format('d M Y') : '-' }}
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $j->produk->nama_produk ?? 'Produk Dihapus' }}</div>
                            <div class="text-xs text-slate-400">{{ $j->produk->kategori ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $j->cabang->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center font-bold text-slate-800">
                            {{ $j->jumlah }} pcs
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900">
                            Rp {{ number_format($j->total, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($penjualan->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $penjualan->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
