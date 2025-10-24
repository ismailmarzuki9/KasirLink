<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Gudang_stok;
use App\Models\Produk;

class Gudang_ctrl extends Controller
{

    public function index()
    {
        $dataGudang=Gudang_stok::paginate(10);
        return view('gudang.viewgudang', compact('dataGudang'));
        // if (Produk::count() > 1) {
        //     $dataGudang = DB::table('produk')
        //     ->join('gudang_stok', 'produk.nama_gudang', '=', 'gudang_stok.nama_gudang')
        //     ->select(
        //         'gudang_stok.id', // <-- Tambahkan ini
        //         'produk.nama_gudang',
        //         'gudang_stok.alamat',
        //         'produk.product_code',
        //         DB::raw('SUM(produk.jumlah) as stock_all'),
        //         DB::raw('MAX(gudang_stok.created_at) as created_at')
        //     )
        //     ->groupBy(
        //         'gudang_stok.id', // <-- Tambahkan juga ke groupBy
        //         'produk.nama_gudang',
        //         'gudang_stok.alamat',
        //         'produk.product_code'
        //     )
        //     ->paginate(10);

        //     return view('gudang.viewgudang', compact('dataGudang'));
        // }else{
        //      $dataGudang =[];
        //     }
    }

    public function create()
    {
        return view('gudang.addgudang');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gudang' =>'required|string|max:100',
            'alamat' => 'required|string|max:255',
        ]);

                try {
            Gudang_stok::create([
                'nama_gudang' => $request->nama_gudang,
                'alamat' => $request->alamat,
            ]);

            return redirect()->route('gudang.index')->with('success', 'Data Gudang berhasil ditambahkan!');
        } catch (QueryException $e) {
            // Tangkap error database seperti duplicate entry
            return redirect()->back()
                ->withErrors(['database' => 'Gagal menyimpan data: ' . $e->getMessage()])
                ->withInput(); // agar input sebelumnya tidak hilang
        }
    }

    public function show(string $id)
    {

    }

    // public function edit(string $id)
    // {
    //     //
    //     $gudang = Gudang_stok::findOrFail($id); // atau model yang sesuai
    //     return view('gudang.editgudang', compact('gudang'));
    // }

    // public function update(Request $request, string $id)
    // {
    //     $Gudang_stok = Gudang_stok::findOrFail($id);

    //      $request->validate([
    //         'nama_gudang' =>'required|string|max:100',
    //         'alamat' => 'required|string|max:255',
    //     ]);

    //     $Gudang_stok->update([
    //         'nama_gudang' => $request->nama_gudang,
    //         'alamat' => $request->alamat,
    //     ]);

    //     return redirect()->route('gudang.index')->with('success', 'Data toko berhasil diperbarui.');

    // }

    public function destroy(string $id)
    {
        $gudang = Gudang_stok::findOrFail($id);
        $gudang->delete();
        return redirect()->route('gudang.index')->with('success', 'Data toko berhasil diperbarui.');
    }
}
