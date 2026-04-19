<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokLog extends Model
{
    protected $fillable = ['produk_id', 'user_id', 'tipe', 'jumlah', 'stok_sebelum', 'stok_sesudah', 'keterangan'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
