<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Toko_stok;
// use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;

// class UsersExport implements FromCollection
class UsersExport implements FromQuery, WithHeadings
{
    // /**
    // * @return \Illuminate\Support\Collection
    // */
    // public function collection()
    // {
    //     // return User::all();
    //     return Toko_stok::all();
    // }
    public function query()
    {
        return Toko_stok::query()->select(
            'product_code',
            'nama_toko',
            'selling_price',
            'status',
            'last_update',
            'id_distribusi',
            'jumlah',
        );
    }

    public function headings(): array
    {
        return [
            'Product Code',
            'Nama Toko',
            'Harga Jual',
            'Status',
            'Terakhir Diupdate',
            'ID Distribusi',
            'jumlah',
        ];
    }
}
