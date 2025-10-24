<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko_stok;

class Diskon_ctrl extends Controller
{
    //
    public function diskon_create(Request $request, $id)
    {
        // dd($request->id);
        $stok = Toko_stok::findOrFail($id);

        return view('diskon.diskon_input', compact('stok'));
    }

    public function diskon_store(Request $request, $id)
    {
        $request->validate([
            'selling_price' => 'required|numeric|min:0',
            'nominal_diskon' => 'required|numeric|min:0',
        ]);

        $stok = Toko_stok::findOrFail($id);

        // Update harga dan simpan diskon
        $stok->selling_price = $request->selling_price;
        $stok->nominal_diskon = $request->nominal_diskon; // pastikan kolom ada di DB
        $stok->save();

        return redirect()->route('toko.stok_kasir')->with('success', 'Diskon berhasil diterapkan');
    }

}
