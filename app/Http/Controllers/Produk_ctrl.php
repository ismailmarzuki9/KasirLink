<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Gudang_stok;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Produk_ctrl extends Controller
{

    //
    public function show_produk(){
        $data_produk=Produk::orderBy('created_at', 'desc')->paginate(4000);
        // dd($data_produk);
        return view('produk.viewproduk', compact('data_produk'));
        //  return "<h1>Controller Jalan</h1>";
    }

    public function add_produk(){
        // $cek_nama_gudang = Gudang_stok::all();
        $cek_nama_gudang = Gudang_stok::select('nama_gudang')->distinct()->get();
        return view('produk.addproduk', compact('cek_nama_gudang'));
    }

    public function add_produk_store( Request $request )
    {
        // Validasi proses
        $request->validate([
            // 'product_code' => 'required',
            'name_produk' => 'required',
            'nama_gudang' => 'required',
            'asal_pembelian' => 'required',
            'description' => 'required',
            'size' => 'required',
            'color' => 'required',
            'cost_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock_all' => 'required|integer',
            'gambar_direc' =>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

          // proses upload file
           $gambarPath = null;
        if ($request->hasFile('gambar_direc'))
        {
            $gambarPath = $request->file('gambar_direc')->store('uploads/produk', 'public');
        }

           // Cek apakah product_code sudah ada
        $existingProduct = Produk::where('product_code', $request->product_code)->first();

        $product_code='P' . now()->format('ms') . Str::random(2);
        // $product_code='P'. Str::random(5);
        $product_code_cek = $product_code;

        // Simpan data produk baru (produk_code_detail unik, namun product_code bisa sama)
            $product_code_detail ='PRDD' . uniqid() . Str::random(5);

            $data_insert_produk =  Produk::create([
                'product_code' =>$product_code_cek,
                'product_code_detail' =>$product_code_detail, // dibuat di ctroller dan di input
                'name_produk' => $request->name_produk,
                'nama_gudang' => $request->nama_gudang,
                'asal_pembelian' => $request->asal_pembelian,
                'description' => $request->description,
                'size' =>$request->size,
                'color' => $request->color,
                'cost_price' => $request->cost_price,
                'selling_price' => $request->selling_price,
                'stock_all' => $request->stock_all,
                'gambar_direc' =>$request->gambar_direc,
            ]);


        // START update stok gudang yang dipilih
        if ($data_insert_produk)
            {
                // 1. Cek apakah produk sudah ada di gudang
                $existingStock = Gudang_stok::where('nama_gudang', $data_insert_produk->nama_gudang)
                    ->where('product_code', $data_insert_produk->product_code)
                    ->first();

                if ($existingStock)
                    {
                        // 1a. Jika produk sudah ada di gudang → update stok
                        $existingStock->update([
                            'jumlah_g' => DB::raw("jumlah_g + {$data_insert_produk->stock_all}")
                        ]);
                    } else
                    {
                        // 2. Produk belum ada, cek apakah gudang itu sudah punya produk lain
                        $gudangAdaProdukLain = Gudang_stok::where('nama_gudang', $data_insert_produk->nama_gudang)
                            ->whereNotNull('product_code')
                            ->exists();

                        if ($gudangAdaProdukLain) {
                            // 2a. Sudah ada produk lain di gudang → buat baris baru
                            $gudang = Gudang_stok::where('nama_gudang', $data_insert_produk->nama_gudang)->first();

                            Gudang_stok::create([
                                'nama_gudang'  => $gudang->nama_gudang,
                                'alamat'       => $gudang->alamat,
                                // 'product_code_detail' => $data_insert_produk->product_code_detail,
                                'product_code' => $data_insert_produk->product_code,
                                'jumlah_g'    => $data_insert_produk->stock_all,
                            ]);
                        } else {
                            // 2b. Tidak ada produk di gudang (baris kosong) → update baris tersebut
                            $barisKosong = Gudang_stok::where('nama_gudang', $data_insert_produk->nama_gudang)
                                ->whereNull('product_code')
                                ->first();

                            if ($barisKosong) {
                                $barisKosong->update([
                                    // 'product_code_detail' => $data_insert_produk->product_code_detail,
                                    'product_code' => $data_insert_produk->product_code,
                                    'jumlah_g'    => $data_insert_produk->stock_all,
                                ]);
                            } else {
                                // Kalau nggak ada baris kosong, tetap buat baris baru (fallback)
                                $gudang = Gudang_stok::where('nama_gudang', $data_insert_produk->nama_gudang)->first();

                                Gudang_stok::create([
                                    'nama_gudang'  => $gudang->nama_gudang,
                                    'alamat'       => $gudang->alamat,
                                    // 'product_code_detail' => $data_insert_produk->product_code_detail,
                                    'product_code' => $data_insert_produk->product_code,
                                    'jumlah_g'    => $data_insert_produk->stock_all,
                                ]);
                            }
                        }
                    }

                return redirect()->route('show_produk')->with('success', 'Produk berhasil ditambahkan.');
            } else
            {
                return back()->with('error', 'Produk gagal disimpan.');
            }
        // END update stok gudang yang dipilih
        // return redirect()->route('show_produk')->with('success', 'Produk berhasil ditambahkan.');
    }


    // EDIT
    public function show_edit_produk($id){
        $data_produk = Produk::findOrFail($id);
        // $list_gudang = Gudang_stok::all(); // ambil semua gudang
        $list_gudang = Gudang_stok::select('nama_gudang')->distinct()->get();

        return view('produk.editproduk', compact('data_produk', 'list_gudang'));
    }

    public function update_produk(Request $request, $id)
    {
        $validated = $request->validate([
            'name_produk'   => 'required',
            'nama_gudang'   => 'required',
            'asal_pembelian' => 'required',
            'description'   => 'required',
            'size'          => 'required',
            'color'         => 'required',
            'cost_price'    => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock_all'        => 'required|integer',
            'gambar_direc'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

         // Ambil produk lama
        $produk = Produk::findOrFail($id);
        $jumlah_lama = $produk->stock_all;

        // Update data produk
        $produk->update($validated);

        // Update stok di gudang
         // Cari apakah stok dengan product_code ini sudah ada di tabel Gudang_stok
        $existingStock = Gudang_stok::where('nama_gudang', $validated['nama_gudang'])
            ->where('product_code', $produk->product_code)
            ->first();

        if ($existingStock) {
            $stok_baru = $existingStock->jumlah_g - $jumlah_lama + $validated['stock_all'];

            if ($stok_baru > 0) {
                $existingStock->update([
                    'jumlah_g' => $stok_baru
                ]);
            } else {
                $existingStock->update([
                    'product_code' => null,
                    'jumlah_g' => null
                ]);
            }
        }else
        {
            // Cek apakah gudang tersebut sudah ada dengan product_code lain
            $gudang_sama = Gudang_stok::where('nama_gudang', $validated['nama_gudang'])->first();

            if ($gudang_sama) {
                // Jika gudang sudah ada tapi product_code beda → buat baris baru dengan nama_gudang & alamat yang sama
                Gudang_stok::create([
                    'nama_gudang'  => $gudang_sama->nama_gudang,
                    'alamat'       => $gudang_sama->alamat,
                    'product_code' => $produk->product_code,
                    'jumlah_g'    => $validated['stock_all'],
                ]);
            } else {
                // Jika gudang belum pernah ada sama sekali, kamu bisa handle logika sesuai kebutuhan
                return back()->with('error', 'Gudang tidak ditemukan di tabel stok.');
            }
        }

        return redirect()->route('show_produk')->with('success', 'Produk & stok berhasil diperbarui.');
    }


    public function delet_produk(Request $request, $id)
    {
        // Ambil produk berdasarkan ID
        $produk = Produk::findOrFail($id);

        // Simpan nilai product_code dan jumlah sebelum menghapus
        $product_code = $produk->product_code;
        $jumlah_produk = $produk->stock_all;

        // Hapus produk
        $produk->delete();

        // Ambil data gudang stok berdasarkan product_code
        $gudang = Gudang_stok::where('product_code', $product_code)->first();

        if ($gudang) {
            // Hitung stok baru
            $stok_baru = $gudang->jumlah_g - $jumlah_produk;

            if ($stok_baru > 0) {
                // Update dengan stok yang dikurangi
                $gudang->update([
                    'jumlah_g' => $stok_baru
                ]);
            } else {
                // Jika stok habis atau minus, reset product_code dan stock_all
                $gudang->update([
                    'product_code' => null,
                    'stock_all' => null
                ]);
            }
        }

        return redirect()->route('show_produk')->with('success', 'Produk berhasil dihapus.');
    }
}
