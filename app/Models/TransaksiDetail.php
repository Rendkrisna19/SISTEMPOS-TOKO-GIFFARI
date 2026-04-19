<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'transaksi_id', 
        'produk_id', 
        'qty', 
        'harga_satuan', 
        'subtotal'
    ];

    // Relasi balik ke Transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}