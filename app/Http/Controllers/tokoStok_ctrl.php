<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko_stok;
use App\Models\Distribusi_stok;
use App\Models\Produk;

class tokoStok_ctrl extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Distribusi_stok::where('status', 'dikirim')->get(); // <-- tambahkan ->get()

        return view('toko_stok.penerimaan_tokostok', compact('data'));
    }

    public function toko_stokAll(){
        // $data = Toko_stok::paginate(10);
        // return view('toko_stok.tokostokAll', compact('data'));

        $data = Toko_stok::select('name_produk', 'nama_toko', 'jumlah')->get();
        return view('toko_stok.tokostokAll', compact('data'));
    }

    // public function create()
    // {

    // }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $distribusi_code = $request->input('distribusi_code');
    //     // dd($distribusi_id); //atau proses update status
    //     if (empty($distribusi_code)) // Jika data yang dikirm distribusi_code tidak kosong
    //         {
    //             // Ambil semua data distribusi stok dengan kode yang dipilih
    //             $records = Distribusi_stok::whereIn('distribusi_code', $codes)->get();
    //             // Update status pada setiap distribusi
    //             foreach ($records as $record) {
    //                 $record->status = 'diterima';
    //                 $record->save();
    //         }
    //         //  Jika kolom status Distribusi_stok bernilai diterima
    //         //  query elogquen tabel Gudang_stok berdasarkan asal_distribusi
    //         //  lakukan update tabel Gudang_stok untuk kolom stock_all dimana asal_distribusi sama nilainya dengan nama_gudang
    //         //  lakukan update kolom stock_all di tabel Gudang_stok setiap baris Produc_code_detail, stock_all yang sekarang dikurang jumlah_produk per masing-masing produc_code_detail

    //         // lakukan insert data ke tabel toko_stok
    //         // dimana
    //         // product_code_detail diambildari $records->product_code_detail
    //         // product_code diambl dari $records->product_code
    //         // toko_id diambil dari $record->ke_toko_id
    //         // nama_toko diambil dari $record->nama_toko
    //         // jumlah di ambil dari $record->jumlah_produk
    //         // id_distribusi diambil dari $record->distribusi_code
    //         // created_at,updated_at,last_update ambil waktu sekarang
    //     }else{
    //         return ('Gagal input stok toko dan upadte status');
    //     }
    // }


    public function store(Request $request)
{
    // dd($request);
    $distribusi_id = $request->input('distribusi_code'); // Ambil ID distribusi

    if (!empty($distribusi_id)) {
        // Ambil data distribusi berdasarkan ID
        $records = Distribusi_stok::where('distribusi_code', $distribusi_id)->get();

        foreach ($records as $record) {
            // Update status jadi diterima
            $record->status = 'diterima';
            $record->save();

            // 1. Update stok gudang: kurangi jumlah produk dari stok gudang asal
            \DB::table('gudang_stok')
                ->where('nama_gudang', $record->asal_distribusi)
                ->where('product_code', $record->product_code)
                ->decrement('jumlah_dalam_pending', $record->jumlah_produk);

            // query untuk mendaptkan harga jual dan name_produk berdasrkan product_code
           $get_produk = Produk::where('product_code', $record->product_code)->first();


            // 2. Simpan ke tabel toko_stok
            Toko_stok::create([
                'product_code'        => $record->product_code,
                'kode_toko'             => $record->kode_toko,
                'nama_toko'           => $record->nama_toko,
                'name_produk'           => $get_produk->name_produk,
                'jumlah'       => $record->jumlah_produk,
                // 'id_distribusi'       => $record->distribusi_code,
                'selling_price' => $get_produk->selling_price,
                'id_distribusi'       => $record->id,
                'status'              => $record->status,
                'created_at'          => now(),
                'updated_at'          => now(),
                'last_update'         => now()
            ]);
        }

        return redirect()->back()->with('success', 'Data distribusi berhasil diterima dan stok toko ditambahkan.');
    } else {
        return redirect()->back()->with('error', 'Gagal input stok toko dan update status distribusi.');
    }
}


    public function show(string $id)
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
