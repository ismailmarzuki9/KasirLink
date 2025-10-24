<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gudang_stok;
use App\Models\Toko_stok;

class DistribusiCheckStokController extends Controller
{

    public function cekStok($produkCode)
    {
        $gudangStok = Gudang_stok::where('product_code', $produkCode)->sum('jumlah_g');
        $tokoStok = Toko_stok::where('product_code', $produkCode)->sum('jumlah'); // sesuaikan juga ini jika perlu

        return response()->json([
            'dari_gudang' => $gudangStok,
            'dari_toko' => $tokoStok,
        ]);
    }

}
