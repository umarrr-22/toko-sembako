<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokKeluar;
use Illuminate\Http\Request;

class StokKeluarController extends Controller
{
    public function index()
    {
        $stokKeluar = StokKeluar::with(['barang', 'user'])->latest()->get();
        
        return view('stok-keluar.index', [
            'header' => 'Stok Keluar',
            'headerIcon' => 'arrow-up',
            'stokKeluar' => $stokKeluar
        ]);
    }

    public function create()
    {
        $barang = Barang::all();
        
        return view('stok-keluar.create', [
            'header' => 'Catat Stok Keluar',
            'headerIcon' => 'plus-circle',
            'barang' => $barang
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $barang->decrement('stok', $request->jumlah);

        StokKeluar::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_keluar' => $request->tanggal_keluar,
            'keterangan' => $request->keterangan,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Stok keluar berhasil dicatat');
    }

    public function destroy(StokKeluar $stokKeluar)
    {
        $stokKeluar->barang->increment('stok', $stokKeluar->jumlah);
        $stokKeluar->delete();

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Data stok keluar berhasil dihapus');
    }
}