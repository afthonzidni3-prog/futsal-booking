<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Cabang;
use Illuminate\Http\Request;

// Controller CRUD untuk data lapangan
class LapanganController extends Controller
{
    // Tampilkan daftar semua lapangan
    public function index()
    {
        // with('cabang') = eager loading untuk menghindari N+1 query problem
        $lapangan = Lapangan::with('cabang')->latest()->paginate(10);
        return view('lapangan.index', compact('lapangan'));
    }

    // Form tambah lapangan baru
    public function create()
    {
        $cabang = Cabang::all(); // Untuk dropdown pilih cabang
        return view('lapangan.create', compact('cabang'));
    }

    // Simpan lapangan baru
    public function store(Request $request)
    {
        $request->validate([
            'cabang_id'     => 'required|exists:cabang,id',
            'nama'          => 'required|string|max:100',
            'jenis'         => 'required|string|max:50',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        Lapangan::create($request->all());
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil ditambahkan!');
    }

    // Form edit lapangan
    public function edit(Lapangan $lapangan)
    {
        $cabang = Cabang::all();
        return view('lapangan.edit', compact('lapangan', 'cabang'));
    }

    // Update data lapangan
    public function update(Request $request, Lapangan $lapangan)
    {
        $request->validate([
            'cabang_id'     => 'required|exists:cabang,id',
            'nama'          => 'required|string|max:100',
            'jenis'         => 'required|string|max:50',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        $lapangan->update($request->all());
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil diperbarui!');
    }

    // Hapus lapangan
    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();
        return redirect()->route('lapangan.index')->with('success', 'Lapangan berhasil dihapus!');
    }
}
