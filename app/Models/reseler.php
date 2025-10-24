<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class reseler extends Model
{
    use HasFactory;

    protected $table = 'reseler';

    protected $fillable = [
        'Reseler_code',
        'product_code',
        'jumlah',
        'harga_jual',
        'keterangan',
        'user_id',
    ];

    /**
     * Relasi ke User (banyak transaksi reseller dibuat oleh 1 user).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi ke Gudang (setiap reseller ambil produk dari stok gudang).
     */
    public function gudang()
    {
        return $this->belongsTo(Gudang_stok::class, 'product_code', 'product_code');
    }

    /**
     * Relasi ke Transaksi (satu reseller bisa punya banyak transaksi).
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'product_code', 'product_code');
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'product_code', 'product_code');
        // argumen: (Model, foreignKey di tabel ini, ownerKey di tabel tujuan)
    }

}
