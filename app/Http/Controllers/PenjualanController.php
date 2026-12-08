<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Controller untuk penjualan produk (dengan pengurangan stok otomatis)
class PenjualanController extends Controller
{
    // Daftar semua penjualan
    public function index()
    {
        $penjualan = Penjualan::with(['produk', 'cabang'])->latest()->paginate(10);
        return view('penjualan.index', compact('penjualan'));
    }

    // Form input penjualan baru
    public function create()
    {
        // Hanya tampilkan produk yang stoknya masih ada
        $produk = Produk::where('stok', '>', 0)->get();
        $cabang = Cabang::all();
        return view('penjualan.create', compact('produk', 'cabang'));
    }

    // Simpan penjualan - gunakan DB::transaction karena ubah 2 tabel sekaligus
    public function store(Request $request)
    {
        $request->validate([
            'id_cabang' => 'required|exists:cabang,id',
            'id_produk' => 'required|exists:produk,id',
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
        ]);

        // Gunakan transaksi database untuk memastikan atomicity
        try {
            DB::transaction(function () use ($request) {
                $produk = Produk::lockForUpdate()->findOrFail($request->id_produk);

                // Tolak jika stok tidak mencukupi
                if ($produk->stok < $request->jumlah) {
                    throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$produk->stok}");
                }

                $total = $produk->harga * $request->jumlah;

                // Simpan transaksi penjualan
                Penjualan::create([
                    'id_cabang' => $request->id_cabang,
                    'id_produk' => $request->id_produk,
                    'jumlah'    => $request->jumlah,
                    'total'     => $total,
                    'tanggal'   => $request->tanggal,
                ]);

                // Kurangi stok produk
                $produk->decrement('stok', $request->jumlah);
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan!');
    }
}
