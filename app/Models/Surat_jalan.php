<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat_jalan extends Model
{
    //
    protected $table = 'surat_jalan';

    protected $fillable =
    [
        'kode_surat',
        'distribusi_code',
        'pengirim',
        'penerima',
        'status',
        'tanggal_pengiriman',
    ];
    // suart jalan model
    public function distribusi_stok()
    {
        return $this->hasMany(Distribusi_stok::class, 'distribusi_code', 'distribusi_code');
    }

}
