<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokBarang extends Model
{
    use HasFactory;

    protected $table = 'kelompok_barang';
    protected $fillable = ['nama_kelompok', 'deskripsi'];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}