<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    //
     use HasFactory;

    protected $table = 'produk'; // ini bisa ditulis untuk memperjelas

    protected $fillable = [
        'product_code',
        'product_code_detail',
        'name_produk',
        'nama_gudang',
        'asal_pembelian',
        'description',
        'size',
        'color',
        'cost_price',
        'selling_price',
        'stock_all',
        'gambar_direc',
    ];

    // app/Models/Produk.php relasi antar tabel transaksi dengan tabel produk
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
    public function transaksi_all()
    {
        return $this->hasMany(Transaksi_All::class);
    }
    public function laporan_reject()
    {
        return $this->hasMany(Laporan_rejecet::class); // Satu produk bisa tercatat pada banyak laporan reject
    }
    public function distribusi_stok()
    {
        return $this->belongsTo(Distribusi_stok::class);
    }
    // public function gudang_stok()
    // {
    //     return $this->belongsTo(Gudang_stok::class);
    // }
    public function gudang()
    {
        return $this->belongsTo(Gudang_stok::class, 'nama_gudang', 'nama_gudang');
    }

    public function toko_stok()
    {
        return $this->belongsTo(Toko_stok::class);
    }

    public function reseler()
    {
        return $this->hasMany(Reseler::class, 'product_code', 'product_code');
    }


}
