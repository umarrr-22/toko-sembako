<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokKeluar extends Model
{
    use HasFactory;

    protected $table = 'stok_keluar';
    
    protected $fillable = [
        'barang_id',
        'jumlah',
        'tanggal_keluar',
        'keterangan',
        'user_id'
    ];

    protected $casts = [
        'tanggal_keluar' => 'date', // Add this line to cast to Carbon instance
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}