<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi_stok;
use App\Models\Produk;
use App\Models\Toko;
use App\Models\Toko_stok;
use App\Models\Gudang_stok;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class Distribusi_ctrl extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $distribusi=Distribusi_stok::with('Produk')->paginate(10);
        return view('distribusi.indexdistribusi', compact('distribusi'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('distribusi.createdistribusi',  [
                                                    // 'produk' => Produk::all(),
                                                    'toko' => Toko::all(),
                                                    'gudang' => Gudang_stok::all()
                                                ]);
    }

    // START input data pada saat creat data
    public function getAsalList($tipe)
    {
        if ($tipe === 'gudang') {
            return Gudang_stok::select('nama_gudang as id', 'nama_gudang as nama')
                ->distinct()
                ->get();
        } elseif ($tipe === 'toko') {
            return Toko_stok::select('nama_toko', 'nama_toko as nama')
                ->distinct()
                ->get();
        } else {
            return [];
        }
    }

    public function getProdukByAsal($tipe, $idOrNama)
    {
        if ($tipe === 'gudang') {
            return Gudang_stok::where('nama_gudang', $idOrNama)
                ->where('jumlah_g', '>', 0)
                ->select('id', 'product_code', 'jumlah_g as stock_all')
                ->get();
        } elseif ($tipe === 'toko') {
            return Toko_stok::where('nama_toko', $idOrNama)
                ->where('jumlah', '>', 0)
                ->select('id', 'product_code as product_code', 'jumlah as stock_all')
                ->get();
        } else {
            return response()->json([]);
        }
    }

    // END input data pada saat creat data

    public function store(Request $request)
    {

        // Validasi input
        $request->validate
        ([
            'asal_tipe' => 'required|in:gudang,toko',
            'asal_distribusi' => 'required|string',
            'product_id' => 'required|array|min:1',
            'jumlah_produk'=>'required|array',
            // 'ke_toko_id' => 'required|exists:toko,id',
            'kode_toko' => 'required',
            'tggl_distribusi' => 'required|date',
        ]);

        $distribusi_code = 'DIS' . now()->format('YmdHis') . Str::random(5);
        Log::debug('ID distribusi all yang dihasilkan id_trxall: ' . $distribusi_code);

        foreach ($request->product_id as $kodeProduk)
            {
                // Ambil jumlah produk untuk kode produk saat ini
                $jumlah_produk = $request->jumlah_produk[$kodeProduk] ?? 0;
                // dd($jumlah_produk);
                // Ambil data produk dari kode
                $produk = Produk::where('product_code', $kodeProduk)->firstOrFail();
                $nama_toko = Toko::where('kode_toko', $request->kode_toko)->value('nama');
                // dd($nama_toko);

                $data_berhasil = Distribusi_stok::create([
                    // 'product_code_detail' => $produk->product_code_detail,
                    'product_code' => $kodeProduk,
                    'distribusi_code' => $distribusi_code,
                    'asal_distribusi' => $request->asal_distribusi,
                    'asal_tipe' => $request->asal_tipe,
                    'kode_toko' => $request->kode_toko,
                    'nama_toko' => $nama_toko,
                    'jumlah_produk' => $jumlah_produk,
                    'tggl_distribusi' => $request->tggl_distribusi,
                    'status' => 'pending',
                    'deskripsi' => $request->deskripsi,
                    'last_update' => now(),
                ]);
                    // jika berhasil menambahkan distribusi update tabel gudang kurangi jumlah dengan jumlah yang telah berstatus pending
                // Kurangi stok gudang dan tambahkan ke reserved ====
                if ($request->asal_tipe === 'gudang') {
                    $gudangStok = Gudang_stok::where('nama_gudang', $request->asal_distribusi)
                        ->where('product_code', $produk->product_code)
                        ->first();

                    if ($gudangStok && $gudangStok->jumlah_g >= $jumlah_produk) {
                        // Kurangi stok utama
                        $gudangStok->jumlah_g -= $jumlah_produk;

                        // Tambahkan ke reserved
                        $gudangStok->jumlah_dalam_pending += $jumlah_produk;

                        $gudangStok->save();
                    } else {
                        // Jika stok tidak cukup, batalkan transaksi ini
                        Log::error("Stok gudang tidak cukup untuk produk {$kodeProduk}");
                        return redirect()->back()->withErrors("Stok gudang tidak cukup untuk produk {$kodeProduk}");
                    }
                }elseif ($request->asal_tipe === 'toko') { // jika asal dari toko_stok makankurangi jumlah yang ada di toko_stok
                    $stokList = Toko_stok::where('nama_toko', $request->asal_distribusi)
                        ->where('product_code', $produk->product_code)
                        ->get();
                        // dd($toko_stok);
                        $sisa = $jumlah_produk; // jumlah yang harus diambil

                        foreach ($stokList as $stok)
                        {
                            if ($sisa <= 0) break; // kalau sudah terpenuhi, stop loop

                            if ($stok->jumlah >= $sisa)
                                {
                                    // cukup ambil dari stok ini
                                    $stok->jumlah -= $sisa;
                                    $stok->save();
                                    $sisa = 0;
                                } else
                                {
                                    // stok tidak cukup, habiskan stok ini lalu lanjut ke baris berikutnya
                                    $sisa -= $stok->jumlah;
                                    $stok->jumlah = 0;
                                    $stok->save();
                                }
                        }

                            if ($sisa > 0)
                        {
                            // artinya stok total tidak mencukupi
                            Log::error("stok di tabel toko tidak cukup {$produk->product_code}");
                            return redirect()->back()->withErrors("Stok tidak mencukupi untuk {$produk->product_code}");
                        }

                        // if ($toko_stok && $toko_stok->jumlah >= $jumlah_produk) {
                        //     // kurangi stok di tabel toko
                        //     $toko_stok->jumlah-= $jumlah_produk;
                        //     $toko_stok->save();
                        // }else{
                        //     Log::error("stoko di tabel toko tidak cukup {$kodeProduk}");
                        //     return redirect()->back()->withErrors("Stok tidak mencukupi");
                        // }

                }else{
                    return redirec()->back()->withErrors("asal produk belum dipilih");
                }
            }

        return redirect()->route('distribusi.index')->with('success', 'Distribusi stok berhasil disimpan.');
    }

    public function showdetail(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
