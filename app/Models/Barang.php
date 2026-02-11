<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    use HasFactory;

    protected $fillable = [
        'kelompok_barang_id',
        'kode_barang',
        'nama_barang',
        'deskripsi',
        'foto_barang',
        'harga',
        'stok'
    ];

    public function kelompokBarang()
    {
        return $this->belongsTo(KelompokBarang::class);
    }

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class);
    }
}