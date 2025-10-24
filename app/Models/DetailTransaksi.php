<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    //
     protected $table = 'detail_transaksi';

      protected $fillable = [
        'id',
        'transaksi_id',
        'produk_id',
        'kode_toko',
        'jumlah',
        'harga',
        'total_harga',
    ];

    // Setiap detailtransaksi mengacu ke satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // Setiap detail mengacu ke satu transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}
