<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

// Controller CRUD peralatan yang bisa disewa
class PeralatanController extends Controller
{
    // Daftar semua peralatan
    public function index()
    {
        $peralatan = Peralatan::latest()->paginate(10);
        return view('peralatan.index', compact('peralatan'));
    }

    // Form tambah peralatan baru
    public function create()
    {
        return view('peralatan.create');
    }

    // Simpan peralatan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'harga_sewa'     => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
        ]);

        Peralatan::create($request->only(['nama_peralatan', 'harga_sewa', 'stok']));

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan!');
    }

    // Form edit peralatan
    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    // Simpan perubahan peralatan
    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'harga_sewa'     => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
        ]);

        $peralatan->update($request->only(['nama_peralatan', 'harga_sewa', 'stok']));

        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil diperbarui!');
    }

    // Hapus peralatan
    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus!');
    }
}
