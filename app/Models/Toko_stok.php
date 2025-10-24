<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko_stok extends Model
{
    //
    protected $table = 'toko_stok';

    protected $fillable =
    [
        'product_code',
        'kode_toko',
        'nama_toko',
        'name_produk',
        'jumlah',
        'selling_price',
        'nominal_diskon',
        'id_distribusi',
        'status',
        'last_update'
    ];

    public function toko()
    {
        return $this->hasOne(Toko::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    public function distribusi_stok()
    {
        return $this->belongsTo(Distribusi_stok::class);
    }
}
