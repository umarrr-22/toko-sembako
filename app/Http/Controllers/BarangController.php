<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KelompokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kelompokBarang')->latest()->get();
        $kelompokBarang = KelompokBarang::all();
        
        return view('barang.index', [
            'header' => 'Daftar Barang',
            'headerIcon' => 'box-open',
            'barang' => $barang,
            'kelompokBarang' => $kelompokBarang,
            'selectedKelompok' => null
        ]);
    }

    public function filter(Request $request)
    {
        $kelompokId = $request->kelompok_id;
        
        $barang = Barang::with('kelompokBarang')
            ->when($kelompokId, function($query) use ($kelompokId) {
                return $query->where('kelompok_barang_id', $kelompokId);
            })
            ->latest()
            ->get();

        $kelompokBarang = KelompokBarang::all();
        
        return view('barang.index', [
            'header' => 'Daftar Barang',
            'headerIcon' => 'box-open',
            'barang' => $barang,
            'kelompokBarang' => $kelompokBarang,
            'selectedKelompok' => $kelompokId
        ]);
    }

    public function create()
    {
        $kelompokBarang = KelompokBarang::all();
        
        return view('barang.create', [
            'header' => 'Tambah Barang',
            'headerIcon' => 'plus-circle',
            'kelompokBarang' => $kelompokBarang
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelompok_barang_id' => 'required|exists:kelompok_barang,id',
            'nama_barang' => 'required|max:100|unique:barang',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric|min:0',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('foto_barang');
        $data['kode_barang'] = 'BRG-' . Str::upper(Str::random(6));

        if ($request->hasFile('foto_barang')) {
            $data['foto_barang'] = $request->file('foto_barang')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        $kelompokBarang = KelompokBarang::all();
        
        return view('barang.edit', [
            'header' => 'Edit Barang',
            'headerIcon' => 'edit',
            'barang' => $barang,
            'kelompokBarang' => $kelompokBarang
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kelompok_barang_id' => 'required|exists:kelompok_barang,id',
            'nama_barang' => 'required|max:100|unique:barang,nama_barang,'.$barang->id,
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric|min:0',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'hapus_foto' => 'nullable'
        ]);

        $data = $request->except('foto_barang', 'hapus_foto');

        // Handle hapus foto
        if ($request->has('hapus_foto') && $barang->foto_barang) {
            Storage::disk('public')->delete($barang->foto_barang);
            $data['foto_barang'] = null;
        }

        // Handle upload foto baru
        if ($request->hasFile('foto_barang')) {
            if ($barang->foto_barang) {
                Storage::disk('public')->delete($barang->foto_barang);
            }
            $data['foto_barang'] = $request->file('foto_barang')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto_barang) {
            Storage::disk('public')->delete($barang->foto_barang);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}