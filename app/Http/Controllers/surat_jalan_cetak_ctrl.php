<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat_jalan;

class surat_jalan_cetak_ctrl extends Controller
{
    public function cetak($id)
    {
        $surat = Surat_jalan::with('distribusi_stok.produk')->findOrFail($id);

        return view('pengiriman.temlet_surat_jalan', compact('surat'));
    }

}
