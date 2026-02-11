<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    use HasFactory;

    protected $table = 'stok_masuk';
    
    protected $fillable = [
        'barang_id', 
        'jumlah', 
        'tanggal_masuk', 
        'keterangan', 
        'user_id'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date', // Cast to Carbon instance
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