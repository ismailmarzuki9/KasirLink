<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;



class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

        public $incrementing = false; // Non-incrementing key
        protected $keyType = 'string'; // Key tipe string
      protected static function boot() // genereted ID
    {
        parent::boot();

        // Set UUID saat model dibuat
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }
    protected $fillable = [ // berfungsi untuk mengizinkan kolom mana saja yang boleh di isi oleh user
        'id_karyawan',
        'name',
        'email',
        'role_user',
        'kode_toko',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function toko()
    {
    return $this->belongsTo(Toko::class,'kode_toko','kode_toko'); // seharus one to many karena admin harus bisa mengakses semua toko maka many to many
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
    public function transaksiall()
    {
        return $this->hasMany(TransaksiAll::class);
    }
    public function laporan_reject()
    {
        return $this->hasMany(Laporan_reject::class);
    }
    public function reselers()
    {
        return $this->hasMany(Reseler::class);
    }

}
