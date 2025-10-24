<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang_stok extends Model
{
    //
    protected $table='gudang_stok';

    protected $fillable =
    [
        'nama_gudang',
        'alamat',
        // 'product_code_detail',
        'product_code',
        'jumlah_g',
    ];

    public function produks()
    {
        return $this->belongsTo(Produk::class, 'nama_gudang', 'nama_gudang');
    }

    public function produk()
    {
        // return $this->belongsTo(Produk::class, 'product_code', 'product_code');
        return $this->belongsTo(Produk::class, 'product_code', 'product_code');
    }


    public function distribusi_stok()
    {
        return $this->belongsTo(Distribusi_stok::class);
    }
}
