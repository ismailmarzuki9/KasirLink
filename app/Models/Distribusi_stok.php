<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribusi_stok extends Model
{
    //
    protected $table = 'distribusi_stok';

    protected $fillable =
    [
        'distribusi_code',
        // 'product_code_detail',
        'product_code',
        'asal_distribusi',
        'asal_tipe',
        'nama_toko',
        'kode_toko',
        'jumlah_produk',
        'tggl_distribusi',
        'status',
        'deskripsi',
        'last_update',
    ];

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_code', 'product_code');
    }
    public function gudang_stok()
    {
        return $this->belongsTo(Gundang_stok::class);
    }
    public function toko_stok()
    {
        return $this->belongsTo(Toko_stok::class);
    }
    // model distribusi
    public function surat_jalan()
    {
        return $this->belongsTo(Surat_jalan::class, 'surat_jalan_id');
    }

}
