@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Pelanggan</h2>
            <p class="text-xs text-slate-500 mt-1">Daftar kontak penyewa dan member futsal yang terdata</p>
        </div>
        <a href="{{ route('pelanggan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pelanggan</span>
        </a>
    </div>

    @if($pelanggan->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="users" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Data Pelanggan</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Daftarkan pelanggan atau kapten tim futsal untuk mempermudah proses booking lapangan.</p>
        <a href="{{ route('pelanggan.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pelanggan Pertama</span>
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
                        <th class="py-4 px-6">Nama Lengkap</th>
                        <th class="py-4 px-6">Kontak Telepon / WhatsApp</th>
                        <th class="py-4 px-6">Alamat Email</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($pelanggan as $i => $p)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $pelanggan->firstItem() + $i }}</td>
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-900">{{ $p->nama }}</div>
                            <div class="text-xs text-slate-400">ID Member #{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-xs font-semibold border border-emerald-200/60">
                                <i data-lucide="phone-call" class="w-3.5 h-3.5 text-emerald-600"></i>
                                {{ $p->telepon }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-slate-600">
                            {{ $p->email ?? '-' }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('pelanggan.edit', $p) }}" data-tooltip="Edit Pelanggan" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this, 'Hapus Pelanggan', 'Apakah Anda yakin ingin menghapus data pelanggan {{ $p->nama }}?')" data-tooltip="Hapus Pelanggan" class="p-2 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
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
        @if($pelanggan->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $pelanggan->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
