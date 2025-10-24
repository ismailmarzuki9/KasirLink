<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{

    protected $table = 'Transaksi';

    protected $fillable =
    [
        'toko_id',
        'user_id',
        'product_code',
        'kode_transaksi',
        'jumlah',
        'harga',
        'total_harga'
    ];


    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function Transaksi_All()
    {
        return $this->belongsTo(Transaksi_All::class, 'transaksi_id');
    }

   public function toko()
   {
        return $this->belongsTo(Toko::class, 'toko_id', 'kode_toko');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
