<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;

// Controller CRUD untuk data cabang
class CabangController extends Controller
{
    // Tampilkan daftar semua cabang
    public function index()
    {
        // withCount('lapangan') menambahkan kolom lapangan_count otomatis
        $cabang = Cabang::withCount('lapangan')->latest()->paginate(10);
        return view('cabang.index', compact('cabang'));
    }

    // Tampilkan form tambah cabang baru
    public function create()
    {
        return view('cabang.create');
    }

    // Simpan data cabang baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'alamat'  => 'required|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        Cabang::create($request->all());
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil ditambahkan!');
    }

    // Tampilkan form edit cabang
    public function edit(Cabang $cabang)
    {
        return view('cabang.edit', compact('cabang'));
    }

    // Update data cabang di database
    public function update(Request $request, Cabang $cabang)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'alamat'  => 'required|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        $cabang->update($request->all());
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil diperbarui!');
    }

    // Hapus data cabang
    public function destroy(Cabang $cabang)
    {
        $cabang->delete();
        return redirect()->route('cabang.index')->with('success', 'Cabang berhasil dihapus!');
    }
}
