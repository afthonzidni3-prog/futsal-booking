<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pelanggan - FutsalPro Hub</title>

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
        <!-- Left Side: Brand Visual & Information -->
        <div class="md:w-5/12 bg-navy p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-orange/20 blur-3xl"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-orange flex items-center justify-center text-white shadow-lg shadow-orange/30">
                        <i data-lucide="trophy" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-xl tracking-wider text-white">
                            FUTSAL<span class="text-orange">PRO</span>
                        </div>
                        <div class="text-[11px] text-slate-400 uppercase tracking-widest font-semibold">Portal Pelanggan</div>
                    </div>
                </div>

                <div class="space-y-3 my-6">
                    <h2 class="text-2xl font-extrabold text-white leading-snug">
                        Sewa Lapangan Cepat & Transparan
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Daftar akun sekarang untuk memantau jadwal ketersediaan lapangan, booking langsung, sewa peralatan, dan cetak invoice pembayaran.
                    </p>
                </div>
            </div>

            <div class="relative z-10 space-y-2.5 pt-6 border-t border-white/10 text-xs text-slate-300">
                <div class="flex items-center gap-2.5">
                    <div class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-orange shrink-0">
                        <i data-lucide="check" class="w-3 h-3"></i>
                    </div>
                    <span>Booking mandiri tanpa perlu antre di kasir</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-5 h-5 rounded-md bg-white/10 flex items-center justify-center text-orange shrink-0">
                        <i data-lucide="check" class="w-3 h-3"></i>
                    </div>
                    <span>Riwayat reservasi dan kuitansi tercatat rapi</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Registration Form -->
        <div class="md:w-7/12 p-8 sm:p-10 flex flex-col justify-center bg-white">
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Akun Baru</h3>
                <p class="text-sm text-slate-500 mt-1">Lengkapi data diri Anda untuk membuat akun penyewa</p>
            </div>

            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                <div class="space-y-0.5">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            <form id="register-form" action="{{ route('register.post') }}" method="POST" class="space-y-4" onsubmit="handleRegisterSubmit(event)">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Lengkap / Nama Tim <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('name') border-rose-500 @enderror"
                            placeholder="Contoh: Budi Santoso / Elang FC">
                    </div>
                    @error('name')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('email') border-rose-500 @enderror"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Telepon / WhatsApp <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="telepon" value="{{ old('telepon') }}" required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('telepon') border-rose-500 @enderror"
                                placeholder="081234567890">
                        </div>
                        @error('telepon')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Password -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Kata Sandi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="reg-password" name="password" required
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all @error('password') border-rose-500 @enderror"
                                placeholder="Min. 6 karakter">
                            <button type="button" onclick="togglePassword('reg-password', 'reg-eye-1')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="reg-eye-1" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Ulangi Sandi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="reg-password-confirm" name="password_confirmation" required
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-4 focus:ring-orange/20 focus:border-orange transition-all"
                                placeholder="Ulangi kata sandi">
                            <button type="button" onclick="togglePassword('reg-password-confirm', 'reg-eye-2')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <i id="reg-eye-2" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" id="submit-btn"
                        class="w-full bg-orange hover:bg-orange-hover text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-orange/30 hover:shadow-orange/40 transition-all flex items-center justify-center gap-2 text-base disabled:opacity-75 disabled:cursor-not-allowed">
                        <span id="btn-text">Daftar Akun Pelanggan</span>
                        <i id="btn-icon" data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-slate-600">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-navy hover:text-orange underline decoration-2 underline-offset-4 transition-colors">
                    Masuk ke Akun
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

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

        function handleRegisterSubmit(event) {
            const btn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');

            btn.disabled = true;
            btnText.textContent = 'Mendaftarkan akun...';
            btnIcon.setAttribute('data-lucide', 'loader-2');
            btnIcon.classList.add('animate-spin');
            lucide.createIcons();
        }
    </script>
</body>
</html>
