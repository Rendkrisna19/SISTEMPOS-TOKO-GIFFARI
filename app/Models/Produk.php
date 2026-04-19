<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = ['kategori_id', 'sku', 'nama_produk', 'harga', 'stok', 'gambar', 'deskripsi'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}