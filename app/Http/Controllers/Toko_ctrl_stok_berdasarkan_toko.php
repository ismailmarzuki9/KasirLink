<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko_stok;
use Illuminate\Support\Facades\Auth;

class Toko_ctrl_stok_berdasarkan_toko extends Controller
{
    public function show_stok_berdasarkan_kasir()
    {
        $kodeToko = Auth::user()->kode_toko;
        $roleUser = Auth::user()->role_user;

        if ($roleUser === 'kasir') {
            // Ambil stok hanya untuk toko yang sesuai
            $data = Toko_stok::where('kode_toko', $kodeToko)->paginate(20);
        } else {
            // Ambil semua stok untuk role lain (admin/superuser)
            $data = Toko_stok::paginate(20);
        }

        return view('toko.stok_toko_berdasarkan_kasir', compact('data'));
    }

    public function rejeted_barang_brd_toko(Request $request, $product_code)
    { // Kita mengrim data yang akan di rejectd ke halam form input rejeted
        // dd($product_code, $request->all());
        // dd($product_code);
        //    $barang = Toko_stok::where('product_code', $product_code)->firstOrFail();
        $kode_toko = $request->input('kode_toko');

        $barang = Toko_stok::where('product_code', $product_code)
                    ->where('kode_toko', $kode_toko)
                    ->firstOrFail();

        return view('reject.rejected_form', compact('barang'));
    }

}
