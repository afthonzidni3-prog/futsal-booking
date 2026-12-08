<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - FutsalPro Hub</title>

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
        body { font-family: 'Inter', sans-serif; font-size: 16px; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200/80 flex flex-col md:flex-row">
        <!-- Left Side: Brand Visual & Features -->
        <div class="md:w-1/2 bg-navy p-8 sm:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Background Accent Shapes -->
            <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-orange/20 blur-3xl"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-12 h-12 rounded-2xl bg-orange flex items-center justify-center text-white shadow-xl shadow-orange/30">
                        <i data-lucide="trophy" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-2xl tracking-wider text-white">
                            FUTSAL<span class="text-orange">PRO</span>
                        </div>
                        <div class="text-xs text-slate-400 uppercase tracking-widest font-semibold">Management Hub</div>
                    </div>
                </div>

                <div class="space-y-4 my-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                        Platform Manajemen Lapangan Futsal Modern
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Kelola jadwal booking, sewa peralatan, stok penjualan retail, hingga laporan pendapatan multi-cabang dalam satu dashboard terintegrasi.
                    </p>
                </div>
            </div>

            <!-- Feature Pills -->
            <div class="relative z-10 space-y-3 pt-6 border-t border-white/10 text-xs text-slate-300">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-orange shrink-0">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </div>
                    <span>Cegah bentrok jadwal otomatis dengan validasi cerdas</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-orange shrink-0">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </div>
                    <span>Sewa perlengkapan & integrasi pembayaran transparan</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-orange shrink-0">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </div>
                    <span>Laporan performa berkala & struk siap cetak</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="md:w-1/2 p-8 sm:p-12 flex flex-col justify-center bg-white">
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h3>
                <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan kredensial akun administrator</p>
            </div>

            <!-- Global Error Banner -->
            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                <div>
                    <div class="font-bold text-rose-900">Gagal Masuk</div>
                    <div class="text-rose-700 mt-0.5">{{ $errors->first() }}</div>
                </div>
            </div>
            @endif

            <!-- Form -->
            <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-5" onsubmit="handleLoginSubmit(event)">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email', 'admin@futsal.com') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('email') border-rose-500 @enderror"
                            placeholder="nama@domain.com">
                    </div>
                    @error('email')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" value="password123" required
                            class="w-full pl-10 pr-12 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('password') border-rose-500 @enderror"
                            placeholder="••••••••">
                        <!-- Toggle Password Visibility Button -->
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i id="eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                    @error('password')
                    <p class="text-xs text-rose-600 mt-1.5 font-medium flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                        <span>{{ $message }}</span>
                    </p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" id="submit-btn"
                        class="w-full bg-orange hover:bg-orange-hover text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all flex items-center justify-center gap-2 text-base disabled:opacity-75 disabled:cursor-not-allowed">
                        <span id="btn-text">Masuk ke Akun</span>
                        <i id="btn-icon" data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-slate-600">
                Belum memiliki akun? 
                <a href="{{ route('register') }}" class="font-bold text-orange hover:text-orange-hover underline decoration-2 underline-offset-4 transition-colors">
                    Daftar sebagai Pelanggan
                </a>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        // Toggle password visibility
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // Handle login form submit with loading state
        function handleLoginSubmit(event) {
            const btn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');

            btn.disabled = true;
            btnText.textContent = 'Memverifikasi...';
            btnIcon.setAttribute('data-lucide', 'loader-2');
            btnIcon.classList.add('animate-spin');
            lucide.createIcons();
        }
    </script>
</body>
</html>
