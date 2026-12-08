@extends('layouts.app')
@section('title', 'Data Lapangan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Data Lapangan</h2>
            <p class="text-xs text-slate-500 mt-1">Daftar lapangan futsal dan mini soccer yang dapat disewa</p>
        </div>
        <a href="{{ route('lapangan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Lapangan</span>
        </a>
    </div>

    @if($lapangan->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="map-pin" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Data Lapangan</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Tambahkan lapangan pertama Anda untuk mulai menerima reservasi jadwal dari pelanggan.</p>
        <a href="{{ route('lapangan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Lapangan Pertama</span>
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
                        <th class="py-4 px-6">Nama Lapangan</th>
                        <th class="py-4 px-6">Lokasi Cabang</th>
                        <th class="py-4 px-6">Jenis Lapangan</th>
                        <th class="py-4 px-6 text-right">Tarif per Jam</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($lapangan as $i => $l)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $lapangan->firstItem() + $i }}</td>
                        <td class="py-4 px-6 font-bold text-slate-900">{{ $l->nama }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ $l->cabang->nama ?? 'Cabang tidak ditemukan' }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $l->jenis }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900">
                            Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('lapangan.edit', $l) }}" data-tooltip="Edit Lapangan" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('lapangan.destroy', $l) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this, 'Hapus Lapangan', 'Apakah Anda yakin ingin menghapus lapangan {{ $l->nama }}?')" data-tooltip="Hapus Lapangan" class="p-2 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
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
        @if($lapangan->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $lapangan->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
