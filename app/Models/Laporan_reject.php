<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan_reject extends Model
{
    //

     protected $table = 'laporan_reject';

    protected $fillable = [
        'product_code',
        'kode_toko',
        'nama_produk',
        'jumlah_awal',
        'jumlah_reject',
        'jumlah_dlm_pengiriman',
        'status_reject',
        'alasan',
        'tanggal'
    ];

     public function user()
     {
        return $this->belongsTO(User::class);
     }
     public function produk()
     {
        return $this->belongsTo(Produk::class);
     }
}
