<!DOCTYPE html>
<html lang="id" class="h-full" style="background:#E8ECF1">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Futsal Booking System</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN with configuration -->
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
                            subtle: '#244F82',
                        },
                        orange: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                            light: '#FFF7ED',
                            dark: '#C2410C',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            color: #0F172A;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
        }
        /* Custom Tooltip */
        [data-tooltip] {
            position: relative;
        }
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
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        [data-tooltip]:hover::after {
            opacity: 1;
            visibility: visible;
        }
        /* Sidebar desktop collapse transition */
        #sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #sidebar.desktop-collapsed {
            margin-left: -18rem; /* -w-72 */
        }
        /* ── Global Card & Table Styling ── */
        /* Kartu: semua div putih dengan rounded-xl/lg/2xl mendapat border + shadow */
        .bg-white.rounded-xl,
        .bg-white.rounded-lg,
        .bg-white.rounded-2xl {
            border: 1px solid #CBD5E1 !important;
            box-shadow: 0 1px 3px rgba(15,42,74,0.12) !important;
        }
        /* Header tabel: background abu muda */
        thead, thead tr {
            background-color: #F1F5F9 !important;
        }
        thead th {
            color: #475569 !important;
            border-bottom: 1px solid #CBD5E1 !important;
        }
        /* Baris tabel: garis pemisah lebih jelas */
        tbody tr {
            border-bottom: 1px solid #E2E8F0 !important;
        }
        tbody tr:last-child {
            border-bottom: none !important;
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased" style="background:#E8ECF1">
    <div class="min-h-screen flex">

        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm hidden lg:hidden transition-opacity"></div>

        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-navy text-white flex flex-col justify-between -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:z-auto shadow-2xl lg:shadow-none shrink-0">
            <div class="flex flex-col h-full">
                <!-- Brand Header -->
                <div class="h-20 flex items-center justify-between px-6 bg-navy-dark border-b border-white/10 shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-orange flex items-center justify-center text-white shadow-lg shadow-orange/30 group-hover:scale-105 transition-transform">
                            <i data-lucide="trophy" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="font-extrabold text-lg tracking-wider text-white flex items-center gap-1">
                                FUTSAL<span class="text-orange">PRO</span>
                            </div>
                            <div class="text-[11px] text-slate-400 uppercase tracking-widest font-medium">Management Hub</div>
                        </div>
                    </a>
                    <!-- Mobile close button -->
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6 sidebar-scroll">
                    <!-- Section: Utama -->
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</div>
                        <nav class="space-y-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('booking.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('booking.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="calendar-check-2" class="w-4 h-4"></i>
                                <span>Booking Lapangan</span>
                            </a>
                            <a href="{{ route('jadwal.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('jadwal.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="calendar-days" class="w-4 h-4"></i>
                                <span>Jadwal Ketersediaan</span>
                            </a>
                        </nav>
                    </div>

                    <!-- Section: Operasional Futsal -->
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Operasional</div>
                        <nav class="space-y-1">
                            <a href="{{ route('lapangan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('lapangan.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                <span>Data Lapangan</span>
                            </a>
                            <a href="{{ route('cabang.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('cabang.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                                <span>Data Cabang</span>
                            </a>
                            <a href="{{ route('peralatan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('peralatan.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                <span>Sewa Peralatan</span>
                            </a>
                        </nav>
                    </div>

                    <!-- Section: Bisnis & Retail -->
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Toko & Kasir</div>
                        <nav class="space-y-1">
                            <a href="{{ route('produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('produk.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="package" class="w-4 h-4"></i>
                                <span>Stok Produk</span>
                            </a>
                            <a href="{{ route('penjualan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('penjualan.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                <span>Penjualan Retail</span>
                            </a>
                        </nav>
                    </div>

                    <!-- Section: SDM & Kemitraan -->
                    <div>
                        <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Data Master</div>
                        <nav class="space-y-1">
                            <a href="{{ route('pelanggan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pelanggan.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="users" class="w-4 h-4"></i>
                                <span>Data Pelanggan</span>
                            </a>
                            <a href="{{ route('pegawai.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('pegawai.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                <span>Data Pegawai</span>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('laporan.*') ? 'bg-orange text-white shadow-md shadow-orange/20 font-semibold' : 'text-slate-300 hover:bg-navy-light hover:text-white' }}">
                                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                <span>Laporan Keuangan</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- User Footer & Logout -->
                <div class="p-4 bg-navy-dark border-t border-white/10 shrink-0">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="w-9 h-9 rounded-full bg-navy-light border border-white/20 flex items-center justify-center font-bold text-orange text-sm shrink-0">
                                AD
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</div>
                                <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@futsal.com' }}</div>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                            @csrf
                            <button type="submit" data-tooltip="Keluar" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-white/5 rounded-lg transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">
            <!-- Topbar Header -->
            <header class="h-20 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                <div class="flex items-center gap-4">
                    <!-- Toggle Sidebar Button (Mobile & Desktop) -->
                    <button onclick="toggleSidebar()" data-tooltip="Toggle Sidebar" class="p-2.5 text-slate-600 hover:text-navy hover:bg-slate-100 rounded-xl focus:outline-none transition-colors">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <!-- Page Title / Breadcrumb -->
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">@yield('title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-500 hidden sm:block">Kelola operasional dan reservasi lapangan futsal secara efisien</p>
                    </div>
                </div>

                <!-- Topbar Actions -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Current Date Indicator -->
                    <div class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-slate-100 text-xs font-medium text-slate-600">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 py-8" style="background:#F2F6FB">
                <!-- Flash Notification: Success -->
                @if(session('success'))
                <div class="mb-6 flex items-start justify-between gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-900 px-5 py-4 rounded-xl shadow-sm transition-all" role="alert">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-emerald-950">Berhasil</div>
                            <div class="text-sm text-emerald-800">{{ session('success') }}</div>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                @endif

                <!-- Flash Notification: Error -->
                @if(session('error'))
                <div class="mb-6 flex items-start justify-between gap-3 bg-rose-50 border border-rose-200/80 text-rose-900 px-5 py-4 rounded-xl shadow-sm transition-all" role="alert">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-rose-950">Perhatian</div>
                            <div class="text-sm text-rose-800">{{ session('error') }}</div>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                @endif

                <!-- Main Content Yield -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-slate-200/80 py-4 px-4 sm:px-6 lg:px-8 text-center sm:text-left flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
                <div>&copy; {{ date('Y') }} <strong>FutsalPro Management Hub</strong>. Hak Cipta Dilindungi.</div>
                <div class="flex items-center gap-4 text-slate-400">
                    <span>Versi 2.0 Modern</span>
                    <span>•</span>
                    <span class="text-slate-600 font-medium">Sistem Reservasi & Retail</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Global Custom Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-150">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 id="confirm-modal-title" class="text-lg font-bold text-slate-900 tracking-tight">Konfirmasi Hapus</h3>
                        <p id="confirm-modal-message" class="text-sm text-slate-500 mt-1">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
            </div>
            <div class="bg-slate-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeConfirmModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition-all">
                    Batal
                </button>
                <button type="button" onclick="executeConfirmDelete()" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm shadow-md shadow-rose-600/20 transition-all inline-flex items-center gap-2">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Ya, Hapus Data</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts: Lucide, Sidebar State & Confirm Modal -->
    <script>
        // Initialize state on load
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();

            // Load saved sidebar state for desktop
            const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
            if (isCollapsed && window.innerWidth >= 1024) {
                document.getElementById('sidebar').classList.add('desktop-collapsed');
            }
        });

        // Toggle Sidebar function (Mobile & Desktop)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            if (window.innerWidth >= 1024) {
                // Desktop toggle: collapse/expand with localStorage persistence
                const isCollapsed = sidebar.classList.toggle('desktop-collapsed');
                localStorage.setItem('sidebar_collapsed', isCollapsed);
            } else {
                // Mobile toggle: slide-in/out with backdrop
                if (sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
            }
        }

        // Global Custom Confirmation Modal logic
        let activeDeleteForm = null;
        function confirmDelete(element, title = 'Konfirmasi Hapus Data', message = 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.') {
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

        // Global Password visibility toggle
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>
