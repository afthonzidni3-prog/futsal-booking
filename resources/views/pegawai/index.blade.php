@extends('layouts.app')
@section('title', 'Data Pegawai')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Staf & Pegawai</h2>
            <p class="text-xs text-slate-500 mt-1">Daftar staf operasional dan kasir di setiap cabang futsal</p>
        </div>
        <a href="{{ route('pegawai.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:shadow transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pegawai</span>
        </a>
    </div>

    <!-- Filter Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('pegawai.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-64">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Filter Cabang</label>
                <div class="relative">
                    <select name="cabang_id" class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all">
                        <option value="">Semua Cabang</option>
                        @foreach($cabang as $c)
                            <option value="{{ $c->id }}" {{ request('cabang_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-2 pt-5">
                <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-navy-light text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Terapkan</span>
                </button>
                @if(request('cabang_id'))
                <a href="{{ route('pegawai.index') }}" class="text-sm text-slate-500 hover:text-slate-800 px-3 py-2">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    @if($pegawai->isEmpty())
    <!-- Empty State Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-orange/10 text-orange flex items-center justify-center mx-auto mb-4">
            <i data-lucide="user-x" class="w-8 h-8"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-900">Belum Ada Data Pegawai</h3>
        <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1 mb-6">Tambahkan staf kasir atau teknisi lapangan untuk membantu operasional cabang.</p>
        <a href="{{ route('pegawai.create') }}" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-orange/30 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pegawai Pertama</span>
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
                        <th class="py-4 px-6">Nama Pegawai</th>
                        <th class="py-4 px-6">Jabatan</th>
                        <th class="py-4 px-6">Penempatan Cabang</th>
                        <th class="py-4 px-6">Tanggal Masuk</th>
                        <th class="py-4 px-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($pegawai as $i => $p)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 text-slate-400 font-medium">{{ $pegawai->firstItem() + $i }}</td>
                        <td class="py-4 px-6 font-bold text-slate-900">{{ $p->nama }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $p->jabatan }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium border border-blue-200/60">
                                <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                                {{ $p->cabang->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-slate-600 font-medium">
                            {{ $p->tanggal_masuk ? $p->tanggal_masuk->format('d M Y') : '-' }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('pegawai.edit', $p) }}" data-tooltip="Edit Pegawai" class="p-2 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-lg transition-colors">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('pegawai.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this, 'Hapus Pegawai', 'Apakah Anda yakin ingin menghapus data pegawai {{ $p->nama }}?')" data-tooltip="Hapus Pegawai" class="p-2 text-slate-600 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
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
        @if($pegawai->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $pegawai->links() }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
