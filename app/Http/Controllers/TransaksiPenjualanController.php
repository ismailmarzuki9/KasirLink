<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\TransaksiAll;
use App\Models\Transaksi;
use App\Models\Toko_stok;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;


class TransaksiPenjualanController extends Controller
{
    //
    public function index()
    {
        $user = Auth::user();
        // cari toko berdasarkan kode_toko user
        $toko = Toko::where('kode_toko', $user->kode_toko)->first();
        $kodeToko = $user->kode_toko;
        $namaToko = $toko ? $toko->nama : 'Nama Toko Tidak Ditemukan';
        $alamatToko = $toko ? $toko->alamat : 'Alamat tidak tersedia';
        return view('penjualan.showpenjualan', compact('kodeToko', 'user','namaToko', 'alamatToko'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.product_code' => 'required|string|exists:produk,product_code',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.type_pembayaran' => 'required|',
        ]);

        return DB::transaction(function () use ($data) {
            Log::info('Masuk ke dalam transaksi penyimpanan');

            if (!Auth::check()) {
                throw new \Exception("User belum login");
            }

            $user = Auth::user();
            $toko_id = $user->kode_toko;

            if (!$toko_id) {
                throw new \Exception("User tidak memiliki kode_toko");
            }

            $transaksi_idall = 'TRXAL' . now()->format('YmdHis') . Str::random(5);
            Log::debug('ID transaksi all yang dihasilkan id_trxall: ' . $transaksi_idall);

            $totalHarga = 0;
            $data_trx_all = [];

            foreach ($data['items'] as $item) {
                Log::debug('Item yang diproses:', $item);

                $produkList  = Toko_stok::where('product_code', $item['product_code'])
                            ->where('kode_toko', $toko_id)
                            ->get();

                // dd($produk);
                if (!$produkList ) {
                    throw new \Exception("Produk tidak ditemukan");
                }
                // hitung total stok dari semua baris
                $totalStok = $produkList->sum('jumlah');
                $produk = $produkList->first(); // ambil data produk dari baris pertama untuk nama & harga

                if ($totalStok < $item['jumlah']) {
                    throw new \Exception("Stok produk {$produk->name_produk} tidak mencukupi");
                }

                $subtotal = $produk->selling_price * $item['jumlah'];
                $totalHarga += $subtotal;
                $kodeTrxDetail = 'TRXD' . uniqid() . Str::random(5);

                // Simpan ke tabel transaksi
                Transaksi::create([
                    'toko_id' => $toko_id,
                    'user_id' => $user->id,
                    'kode_transaksi' => $kodeTrxDetail,
                    'product_code' => $produk->product_code,
                    'jumlah' => $item['jumlah'],
                    'harga' => $produk->selling_price,
                    'total_harga' => $subtotal,
                ]);

                // $produk->decrement('jumlah', $item['jumlah']);
                // kurangi stok satu per satu sampai habis
                $sisa = $item['jumlah'];
                foreach ($produkList as $stok) {
                    if ($sisa <= 0) break;

                    if ($stok->jumlah >= $sisa) {
                        $stok->decrement('jumlah', $sisa);
                        $sisa = 0;
                    } else {
                        $sisa -= $stok->jumlah;
                        $stok->update(['jumlah' => 0]);
                    }
                }

                // Simpan ke array untuk transaksi all
                $data_trx_all[] = [
                    'id_trxall' => $transaksi_idall,
                    'toko_id' => $toko_id,
                    'user_id' => $user->id,
                    'kode_transaksi' => $kodeTrxDetail,
                    'product_code' => $produk->product_code,
                    'jumlah' => $item['jumlah'],
                    'type_pembayaran' =>$item['type_pembayaran'],
                    'total_harga' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            Log::debug('Isi data_trx_all sebelum insert:', $data_trx_all);

            // Insert seluruh transaksi ke Transaksi_All
        foreach ($data_trx_all as $row) {
                TransaksiAll::create($row);
            }


            // return response()->json(['message' => 'Transaksi berhasil disimpan'], 200);
            return response()->json([
                'success' => true,
                'kode_transaksi' => $data_trx_all[0]['id_trxall'],
                'message' => 'Transaksi berhasil disimpan'
            ],200);

        });
    }

    public function getProduk($kode_produk, $kode_toko)
    {
        $stok = Toko_stok::where('product_code', $kode_produk)
            ->where('kode_toko', $kode_toko)
            ->get();

        if ($stok->isEmpty()) {
            return response()->json(null, 404);
        }

        $totalStock = $stok->sum('jumlah');
        $produk = $stok->first();

        return response()->json([
            'id'            => $produk->id,
            'product_code'  => $produk->product_code,
            'name_produk'   => $produk->name_produk,
            'selling_price' => $produk->selling_price,
            'totalStock'         => $totalStock,
        ]);
    }


    public function show($id) { /* Tampilkan detail */ }
    public function edit($id) { /* Form edit data */ }
    public function update(Request $request, $id) { /* Update data */ }
    public function destroy($id) { /* Hapus data */ }
}
