<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokMasuk;
use Illuminate\Http\Request;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuk = StokMasuk::with(['barang', 'user'])->latest()->get();
        
        return view('stok-masuk.index', [
            'header' => 'Stok Masuk',
            'headerIcon' => 'arrow-down',
            'stokMasuk' => $stokMasuk
        ]);
    }

    public function create()
    {
        $barang = Barang::all();
        
        return view('stok-masuk.create', [
            'header' => 'Tambah Stok Masuk',
            'headerIcon' => 'plus-circle',
            'barang' => $barang
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable'
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $barang->increment('stok', $request->jumlah);

        StokMasuk::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Stok masuk berhasil dicatat');
    }

    public function destroy(StokMasuk $stokMasuk)
    {
        $stokMasuk->barang->decrement('stok', $stokMasuk->jumlah);
        $stokMasuk->delete();

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Data stok masuk berhasil dihapus');
    }
}