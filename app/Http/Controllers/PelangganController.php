<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

// Controller CRUD untuk data pelanggan
class PelangganController extends Controller
{
    // Daftar semua pelanggan
    public function index()
    {
        $pelanggan = Pelanggan::latest()->paginate(10);
        return view('pelanggan.index', compact('pelanggan'));
    }

    // Form tambah pelanggan
    public function create()
    {
        return view('pelanggan.create');
    }

    // Simpan pelanggan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'email'   => 'nullable|email|unique:pelanggan,email',
        ]);

        Pelanggan::create($request->all());
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    // Form edit pelanggan
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Update data pelanggan (sinkronkan nama & email ke akun user jika terhubung)
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            // Unique kecuali untuk record pelanggan & user yang sedang diedit
            'email'   => 'nullable|email|unique:pelanggan,email,' . $pelanggan->id
                . ($pelanggan->user_id ? '|unique:users,email,' . $pelanggan->user_id : ''),
        ]);

        $pelanggan->update($request->only('nama', 'telepon', 'email'));

        if ($pelanggan->user) {
            $userData = ['name' => $request->nama];
            if ($request->filled('email')) {
                $userData['email'] = $request->email;
            }
            $pelanggan->user->update($userData);
        }

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui!');
    }

    // Hapus pelanggan
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
