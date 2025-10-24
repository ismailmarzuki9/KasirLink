<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan_reject;
use App\Models\Toko_stok;
use App\Models\Surat_jalan;
use Illuminate\Support\Str;

class reject_ctrl extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_dari_ctrl = Laporan_reject::paginate(10);
        return view('reject.indexreject', compact('data_dari_ctrl'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {}

    public function kirim(Request $request) // kirim barang rejected
    {
        // Ambil semua ID terpilih
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada barang yang dipilih');
        }

        foreach ($ids as $id) {
            $reject = Laporan_reject::find($id);

            if ($reject) {
                // Ambil jumlah reject
                $jumlah_reject = $reject->jumlah_reject;

                if ($jumlah_reject > 0) {
                    // Update stok
                    $reject->jumlah_dlm_pengiriman += $jumlah_reject;
                    $reject->jumlah_reject = 0;
                    $reject->save();

                    // Buat kode surat jalan
                    $kodeSurat = "SRJ-TK-RJK" . strtoupper(Str::random(5));
                    $distribusiCode = "DIS" . date('Ymd') . strtoupper(Str::random(5));

                    // Insert ke tabel Surat_jalan
                    Surat_jalan::create([
                        'kode_surat' => $kodeSurat,
                        'distribusi_code'  => $distribusiCode,
                        'pengirim'=>$reject->kode_toko,
                        'penerima'=>'Gudang',
                        'status'=>'dikirim',
                        'tanggal_pengiriman'=> now(),
                    ]);
                }
            }
        }

        return redirect()->route('rejected.index')->with('success', 'Barang reject berhasil dikirim ke pengiriman');

    }

    /**
     * Store data dari input rejected
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'product_code'=>'required',
            'kode_toko'=>'required|in:T001,T002,T003,T004,T005,T006',
            'name_produk'=> 'required|string',
            'jumlah_rejeted'=>'required|integer',
            'alasan'=>'required',
        ]);

        $get_jumlah = Toko_stok::where('product_code', $request->product_code)
                       ->where('kode_toko', $request->kode_toko)
                       ->value('jumlah'); // langsung dapat angka

        $berhasil = Laporan_reject::create([
            'product_code'           => $request->product_code,
            'kode_toko'              => $request->kode_toko,
            'nama_produk'            => $request->name_produk,
            'jumlah_awal'            => $get_jumlah,
            'jumlah_reject'         => $request->jumlah_rejeted,
            'jumlah_dlm_pengiriman'  => 0,
            'alasan'                 => $request->alasan,
            'status_reject'          =>'dikirm',
            'tanggal'                => now(),
        ]);

       if (!$berhasil)
        {
        // ✅ Jika gagal simpan
        return redirect()->back()->with('error', 'Gagal menyimpan data reject.');
        }
        // ✅ Jika berhasil, kurangi stok toko
        $this->kurangiStokToko($request->product_code, $request->kode_toko, $request->jumlah_rejeted);

        return redirect()->route('toko.stok_kasir')->with('success', 'Data reject berhasil disimpan dan stok dikurangi.');
    }
    private function kurangiStokToko($productCode, $tokoId, $jumlah)
    {
        $stok = Toko_stok::where('product_code', $productCode)
                        ->where('kode_toko', $tokoId)
                        ->first();

        $stok->jumlah -= $jumlah;
        $stok->save();
    }

    public function show(string $id)
    {}
    public function edit(string $id)
    {}
    public function update(Request $request, string $id)
    {}
    public function destroy(string $id)
    {}
}
