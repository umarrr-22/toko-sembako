<?php

namespace App\Http\Controllers;

use App\Models\KelompokBarang;
use Illuminate\Http\Request;

class KelompokBarangController extends Controller
{
    public function index()
    {
        $kelompokBarang = KelompokBarang::latest()->get();
        
        return view('kelompok-barang.index', [
            'header' => 'Kelompok Barang',
            'headerIcon' => 'layer-group',
            'kelompokBarang' => $kelompokBarang
        ]);
    }

    public function create()
    {
        return view('kelompok-barang.create', [
            'header' => 'Tambah Kelompok Barang',
            'headerIcon' => 'plus-circle'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|max:100|unique:kelompok_barang',
            'deskripsi' => 'nullable|max:255'
        ]);

        KelompokBarang::create($request->all());

        return redirect()->route('kelompok-barang.index')
            ->with('success', 'Kelompok barang berhasil ditambahkan');
    }

    public function edit(KelompokBarang $kelompokBarang)
    {
        return view('kelompok-barang.edit', [
            'header' => 'Edit Kelompok Barang',
            'headerIcon' => 'edit',
            'kelompokBarang' => $kelompokBarang
        ]);
    }

    public function update(Request $request, KelompokBarang $kelompokBarang)
    {
        $request->validate([
            'nama_kelompok' => 'required|max:100|unique:kelompok_barang,nama_kelompok,'.$kelompokBarang->id,
            'deskripsi' => 'nullable|max:255'
        ]);

        $kelompokBarang->update($request->all());

        return redirect()->route('kelompok-barang.index')
            ->with('success', 'Kelompok barang berhasil diperbarui');
    }

    public function destroy(KelompokBarang $kelompokBarang)
    {
        $kelompokBarang->delete();

        return redirect()->route('kelompok-barang.index')
            ->with('success', 'Kelompok barang berhasil dihapus');
    }
}