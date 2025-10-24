<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiAll extends Model
{
    protected $table = 'transaksi_all';
    public $timestamps = true;
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

      protected $fillable =
    [
        'id_trxall',
        'toko_id',
        'user_id',
        'product_code',
        'kode_transaksi',
        'jumlah',
        'type_pembayaran',
        'total_harga'
    ];


    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
