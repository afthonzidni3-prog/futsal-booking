<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Controller untuk autentikasi admin dan pelanggan
class AuthController extends Controller
{
    // Tampilkan halaman form login
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('dashboard') 
                : redirect()->route('pelanggan.dashboard');
        }

        return view('auth.login');
    }

    // Tampilkan form registrasi mandiri untuk pelanggan
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('dashboard') 
                : redirect()->route('pelanggan.dashboard');
        }

        return view('auth.register');
    }

    // Proses registrasi akun pelanggan baru
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'telepon'  => 'required|string|max:25',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.unique'       => 'Alamat email ini sudah terdaftar.',
            'telepon.required'   => 'Nomor telepon/WhatsApp wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Gunakan DB transaction untuk membuat user dan data pelanggan sekaligus
        DB::transaction(function () use ($request) {
            // Buat akun user dengan role pelanggan
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'pelanggan',
            ]);

            // Sinkronkan atau buat data entitas pelanggan
            Pelanggan::updateOrCreate(
                ['email' => $request->email],
                [
                    'user_id' => $user->id,
                    'nama'    => $request->name,
                    'telepon' => $request->telepon,
                ]
            );

            Auth::login($user);
        });

        $request->session()->regenerate();

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di FutsalPro Hub.');
    }

    // Proses login: validasi dan cek kredensial
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Coba autentikasi dengan email dan password
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan sesuai peran pengguna
            if (Auth::user()->isAdmin()) {
                return redirect()->route('dashboard');
            }

            return redirect()->route('pelanggan.dashboard');
        }

        // Jika gagal, kembalikan ke form dengan pesan error
        return back()->withInput()->withErrors(['email' => 'Alamat email atau kata sandi yang Anda masukkan salah.']);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
