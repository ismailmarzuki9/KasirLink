<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    //
    protected $table = 'toko';

    protected $fillable =
    [
        'kode_toko',
        'nama',
        'alamat'

    ];

    public function users()
    {
    return $this->hasmany(User::class, 'kode_toko','kode_toko'); // Satu user  bisa mengakses banyak toko
    }
    public function distribusi_stok()
    {
        return $this->belongsTo(Distribusi_stok::class);
    }
    public function toko_stok()
    {
        return $this->hasOne(Toko_stok::class);
    }


}
