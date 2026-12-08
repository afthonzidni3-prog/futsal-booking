<!DOCTYPE html>
<html lang="id" class="h-full" style="background:#E8ECF1">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pelanggan') - FutsalPro Hub</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                        navy: {
                            DEFAULT: '#0F2A4A',
                            dark: '#0A1C32',
                            light: '#183B64',
                        },
                        orange: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; font-size: 16px; color: #0F172A; }
        [data-tooltip] { position: relative; }
        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            background-color: #0F172A;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 8px;
            border-radius: 6px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: all 0.15s ease-in-out;
            z-index: 60;
        }
        [data-tooltip]:hover::after { opacity: 1; visibility: visible; }
        /* ── Global Card & Table Styling ── */
        .bg-white.rounded-xl,
        .bg-white.rounded-lg,
        .bg-white.rounded-2xl {
            border: 1px solid #CBD5E1 !important;
            box-shadow: 0 1px 3px rgba(15,42,74,0.12) !important;
        }
        thead, thead tr { background-color: #F1F5F9 !important; }
        thead th { color: #475569 !important; border-bottom: 1px solid #CBD5E1 !important; }
        tbody tr { border-bottom: 1px solid #E2E8F0 !important; }
        tbody tr:last-child { border-bottom: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased" style="background:#E8ECF1">

    <!-- Top Navigation Bar for Customer (Navy konsisten dengan Admin) -->
    <header class="bg-navy text-white border-b border-white/10 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between">
                <!-- Brand (sama persis dengan Admin) -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-orange flex items-center justify-center text-white shadow-lg shadow-orange/30 group-hover:scale-105 transition-transform">
                            <i data-lucide="trophy" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="font-extrabold text-lg tracking-wider text-white flex items-center gap-1 leading-none">
                                FUTSAL<span class="text-orange">PRO</span>
                            </div>
                            <div class="text-[11px] text-slate-400 uppercase tracking-widest font-medium mt-0.5">Portal Pelanggan</div>
                        </div>
                    </a>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-1.5">
                        <a href="{{ route('pelanggan.dashboard') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pelanggan.dashboard') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                            Beranda
                        </a>
                        <a href="{{ route('pelanggan.jadwal') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pelanggan.jadwal') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                            Jadwal Lapangan
                        </a>
                        <a href="{{ route('pelanggan.booking.index') }}"
                            class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pelanggan.booking.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                            Riwayat Booking
                        </a>
                    </nav>
                </div>

                <!-- Right Side Profile & Logout -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:block text-right">
                            <div class="text-xs font-semibold text-white leading-tight">{{ auth()->user()->pelanggan->nama ?? auth()->user()->name }}</div>
                            <div class="text-[11px] text-slate-400">Pelanggan</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" data-tooltip="Keluar" class="p-2 text-slate-300 hover:text-orange hover:bg-navy-light rounded-xl transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-slate-300 hover:text-white hover:bg-navy-light rounded-xl">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Dropdown -->
            <div id="mobile-menu" class="hidden md:hidden py-4 border-t border-white/10 space-y-1">
                <a href="{{ route('pelanggan.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pelanggan.dashboard') ? 'bg-orange text-white font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">Beranda</a>
                <a href="{{ route('pelanggan.jadwal') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pelanggan.jadwal') ? 'bg-orange text-white font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">Jadwal Lapangan</a>
                <a href="{{ route('pelanggan.booking.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pelanggan.booking.*') ? 'bg-orange text-white font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">Riwayat Booking</a>
            </div>
        </div>
    </header>

    @yield('hero')

    <!-- Main Content Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Success -->
        @if(session('success'))
        <div class="mb-6 flex items-start justify-between gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-900 px-5 py-4 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
                <div class="text-sm font-medium text-emerald-900">{{ session('success') }}</div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        @endif

        <!-- Flash Error -->
        @if(session('error'))
        <div class="mb-6 flex items-start justify-between gap-3 bg-rose-50 border border-rose-200/80 text-rose-900 px-5 py-4 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </div>
                <div class="text-sm font-medium text-rose-900">{{ session('error') }}</div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Simple Clean Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-400">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div>&copy; {{ date('Y') }} <strong>FutsalPro Hub</strong>. Portal Reservasi Mandiri.</div>
            <div>Arena olahraga modern dengan jadwal ketersediaan langsung.</div>
        </div>
    </footer>

    <!-- Global Confirmation Modal for Cancel Booking -->
    <div id="confirm-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 p-6">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 id="confirm-modal-title" class="text-base font-bold text-slate-900">Batalkan Booking</h3>
                    <p id="confirm-modal-message" class="text-xs text-slate-500 mt-1">Apakah Anda yakin ingin membatalkan booking ini?</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-xs">
                    Batal
                </button>
                <button type="button" onclick="executeConfirmDelete()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs">
                    Ya, Batalkan
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        let activeDeleteForm = null;
        function confirmDelete(element, title = 'Konfirmasi', message = 'Apakah Anda yakin ingin melanjutkan?') {
            activeDeleteForm = element.tagName === 'FORM' ? element : element.closest('form');
            document.getElementById('confirm-modal-title').textContent = title;
            document.getElementById('confirm-modal-message').textContent = message;
            document.getElementById('confirm-modal').classList.remove('hidden');
            document.getElementById('confirm-modal').classList.add('flex');
            lucide.createIcons();
        }

        function closeConfirmModal() {
            document.getElementById('confirm-modal').classList.add('hidden');
            document.getElementById('confirm-modal').classList.remove('flex');
            activeDeleteForm = null;
        }

        function executeConfirmDelete() {
            if (activeDeleteForm) {
                activeDeleteForm.submit();
            }
            closeConfirmModal();
        }
    </script>
    @stack('scripts')
</body>
</html>
