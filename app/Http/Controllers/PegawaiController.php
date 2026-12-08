<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Cabang;
use Illuminate\Http\Request;

// Controller CRUD pegawai
class PegawaiController extends Controller
{
    // Daftar semua pegawai dengan filter cabang
    public function index(Request $request)
    {
        $query = Pegawai::with('cabang');

        // Filter berdasarkan cabang jika dipilih
        if ($request->cabang_id) {
            $query->where('id_cabang', $request->cabang_id);
        }

        $pegawai = $query->latest()->paginate(10)->withQueryString();
        $cabang  = Cabang::all();

        return view('pegawai.index', compact('pegawai', 'cabang'));
    }

    // Form tambah pegawai baru
    public function create()
    {
        $cabang = Cabang::all();
        return view('pegawai.create', compact('cabang'));
    }

    // Simpan pegawai baru
    public function store(Request $request)
    {
        $request->validate([
            'id_cabang'     => 'required|exists:cabang,id',
            'nama'          => 'required|string|max:255',
            'jabatan'       => 'required|string|max:100',
            'tanggal_masuk' => 'required|date',
        ]);

        Pegawai::create($request->only(['id_cabang', 'nama', 'jabatan', 'tanggal_masuk']));

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    // Form edit pegawai
    public function edit(Pegawai $pegawai)
    {
        $cabang = Cabang::all();
        return view('pegawai.edit', compact('pegawai', 'cabang'));
    }

    // Simpan perubahan data pegawai
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'id_cabang'     => 'required|exists:cabang,id',
            'nama'          => 'required|string|max:255',
            'jabatan'       => 'required|string|max:100',
            'tanggal_masuk' => 'required|date',
        ]);

        $pegawai->update($request->only(['id_cabang', 'nama', 'jabatan', 'tanggal_masuk']));

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    // Hapus pegawai
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus!');
    }
}
