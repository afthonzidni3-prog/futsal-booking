<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }} - FutsalPro Hub</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        navy: '#0F2A4A',
                        orange: '#F97316',
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; font-size: 14px; color: #0F172A; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #FFFFFF !important; padding: 0 !important; }
            .invoice-card { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen p-4 sm:p-8">

    <!-- Floating Top Bar Actions -->
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('booking.show', $booking) }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 bg-orange hover:bg-orange-hover text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-orange/30 transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Invoice / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Invoice Sheet -->
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-200/80 p-8 sm:p-12 invoice-card">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-8 border-b border-slate-200">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-9 h-9 rounded-xl bg-orange flex items-center justify-center text-white font-bold">
                        <i data-lucide="trophy" class="w-5 h-5"></i>
                    </div>
                    <div class="font-extrabold text-2xl tracking-wider text-navy">
                        FUTSAL<span class="text-orange">PRO</span>
                    </div>
                </div>
                <div class="text-xs text-slate-500 font-medium">{{ $booking->lapangan->cabang->nama ?? 'Cabang Pusat' }}</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ $booking->lapangan->cabang->alamat ?? 'Arena Futsal Modern' }}</div>
                @if($booking->lapangan->cabang->telepon)
                <div class="text-xs text-slate-400">Telp: {{ $booking->lapangan->cabang->telepon }}</div>
                @endif
            </div>

            <div class="text-left sm:text-right">
                <div class="text-xs font-bold uppercase tracking-widest text-slate-400">Bukti Pembayaran / Struk</div>
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                    #INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                </div>
                <div class="text-xs text-slate-500 mt-1">
                    Tanggal: {{ \Carbon\Carbon::parse($booking->tanggal)->format('d F Y') }}
                </div>
                <div class="mt-2.5">
                    @if($booking->status === 'lunas')
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Lunas
                        </span>
                    @elseif($booking->status === 'dipesan')
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                            Dipesan (Pending)
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                            Batal
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer & Field Info Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-slate-100 text-sm">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Ditagihkan Kepada:</span>
                <div class="font-bold text-slate-900 text-base">{{ $booking->pelanggan->nama }}</div>
                <div class="text-xs text-slate-500 mt-0.5">No. Telp: {{ $booking->pelanggan->telepon }}</div>
                @if($booking->pelanggan->email)
                <div class="text-xs text-slate-500">Email: {{ $booking->pelanggan->email }}</div>
                @endif
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Detail Jadwal Arena:</span>
                <div class="font-bold text-slate-900">{{ $booking->lapangan->nama }} ({{ $booking->lapangan->jenis }})</div>
                <div class="text-xs text-slate-600 mt-0.5">
                    Jam Main: <strong>{{ substr($booking->jam_mulai,0,5) }} – {{ substr($booking->jam_selesai,0,5) }} WIB</strong>
                </div>
                <div class="text-xs text-slate-500 mt-0.5">
                    Lokasi: {{ $booking->lapangan->cabang->nama ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Rented Breakdown Table -->
        @php
            $durasi = (strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai)) / 3600;
            $biayaLapangan = $durasi * $booking->lapangan->harga_per_jam;
        @endphp
        <div class="py-6">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                        <th class="pb-3 text-left">Deskripsi Layanan</th>
                        <th class="pb-3 text-center">Qty / Durasi</th>
                        <th class="pb-3 text-right">Tarif Satuan</th>
                        <th class="pb-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-4">
                            <div class="font-bold text-slate-900">Sewa Lapangan Futsal</div>
                            <div class="text-xs text-slate-500">{{ $booking->lapangan->nama }} • {{ $booking->lapangan->jenis }}</div>
                        </td>
                        <td class="py-4 text-center text-slate-700 font-medium">{{ $durasi }} Jam</td>
                        <td class="py-4 text-right text-slate-700">Rp {{ number_format($booking->lapangan->harga_per_jam, 0, ',', '.') }}</td>
                        <td class="py-4 text-right font-bold text-slate-900">Rp {{ number_format($biayaLapangan, 0, ',', '.') }}</td>
                    </tr>
                    @foreach($booking->sewaPeralatan as $sewa)
                    <tr>
                        <td class="py-3.5">
                            <div class="font-semibold text-slate-800">Sewa Alat: {{ $sewa->peralatan->nama_peralatan }}</div>
                            <div class="text-xs text-slate-400">Peralatan permainan</div>
                        </td>
                        <td class="py-3.5 text-center text-slate-700 font-medium">{{ $sewa->jumlah }} Unit</td>
                        <td class="py-3.5 text-right text-slate-700">Rp {{ number_format($sewa->peralatan->harga_sewa, 0, ',', '.') }}</td>
                        <td class="py-3.5 text-right font-bold text-slate-900">
                            Rp {{ number_format($sewa->peralatan->harga_sewa * $sewa->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Calculation & Totals -->
        <div class="pt-4 border-t border-slate-200 flex justify-end">
            <div class="w-full sm:w-72 space-y-2.5 text-sm">
                <div class="flex justify-between items-center text-slate-600">
                    <span>Total Tagihan:</span>
                    <span class="font-extrabold text-slate-900 text-base">
                        Rp {{ number_format($booking->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-emerald-700 font-semibold">
                    <span>Sudah Dibayar:</span>
                    <span>Rp {{ number_format($booking->totalDibayar(), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                    <span class="text-slate-900 font-bold">Sisa Tagihan:</span>
                    <span class="font-extrabold text-base {{ $booking->sisaTagihan() > 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                        Rp {{ number_format($booking->sisaTagihan(), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Payment Notes / Footer -->
        <div class="mt-12 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-2">
            <div>Struk resmi dicetak secara otomatis oleh sistem FutsalPro Hub.</div>
            <div>Terima kasih atas kepercayaan Anda bermain di arena kami!</div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
