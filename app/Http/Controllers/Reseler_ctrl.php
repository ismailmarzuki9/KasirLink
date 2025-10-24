<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Gudang_stok;
use App\Models\Produk;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Reseler;
use App\Models\Transaksi;
use App\Models\TransaksiAll;

class Reseler_ctrl extends Controller
{
    Public function index(){
        $data_ctrl = Reseler::select(
            'Reseler_code',
            'user_id', // penting agar relasi user tetap bisa dipanggil
            DB::raw('SUM(jumlah) as total_jumlah'),
            DB::raw('SUM(harga_jual) as total_harga'),
            DB::raw('MAX(created_at) as created_at') // ambil tanggal terbaru
        )
        ->groupBy('Reseler_code', 'user_id')
        // ->with('user') // kalau ada relasi user
        ->paginate(15);

        return view('reseler.index_reseler', compact('data_ctrl'));
    }

    public function create(Request $request)
    {

        $gudang = Gudang_stok::with('produk')->get();

        // Buat array produk untuk kebutuhan JS (scanner/manual dropdown)
        $produkData = $gudang->map(function($item) {
            return [
                'product_code' => $item->produk->product_code ?? null,
                'name_produk'  => $item->produk->name_produk ?? null,
                'stok'         => $item->jumlah_g ?? 0,
                'cost_price'   => $item->produk->cost_price ?? 0,
            ];
        })->toArray();

        return view('reseler.create_reseler', compact('gudang', 'produkData'));

    }

    public function store(Request $request)
    {
        // Validasi awal
        $request->validate([
            'produk_id.*'   => 'required|exists:gudang_stok,product_code',
            'jumlah.*'      => 'required|integer|min:1',
            'harga_jual.*'  => 'required|numeric|min:10000',
            'keterangan.*'  => 'nullable|string',
        ], [
            'produk_id.*.required' => 'Produk harus dipilih!',
            'produk_id.*.exists'   => 'Produk tidak ditemukan di gudang!',
            'jumlah.*.min'         => 'Jumlah minimal 1!',
            'harga_jual.*.min'     => 'Harga jual minimal 10000!',
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $tokoId = $request->nama_gudang; // pastikan field ini dikirim di form
            $produkIds   = $request->produk_id;
            $jumlahs     = $request->jumlah;
            $hargas      = $request->harga_jual;
            $keterangans = $request->keterangan;

            $Reseler_code = 'RES' . now()->format('YmdHis') . Str::random(5);
            // Simpan data utama ke tabel Reseler
            foreach ($produkIds as $i => $productCode) {
                Reseler::create([
                    'Reseler_code' => $Reseler_code,
                    'product_code' => $productCode,
                    'jumlah'       => $jumlahs[$i],
                    'harga_jual'   => $hargas[$i],
                    'keterangan'   => $keterangans[$i] ?? null,
                    'user_id'      => $user->id,
                ]);
            }

            // Buat ID transaksi all
            $transaksi_idall = 'TRXAL' . now()->format('YmdHis') . Str::random(5);

            foreach ($produkIds as $i => $productCode) {
                $kodeTrxDetail = 'TRXD' . uniqid() . Str::random(5);
                $jumlah        = $jumlahs[$i];
                $harga         = $hargas[$i];
                $subtotal      = $jumlah * $harga;

                // Simpan ke tabel transaksi
                Transaksi::create([
                    'toko_id'        => $tokoId,
                    'user_id'        => $user->id,
                    'kode_transaksi' => $kodeTrxDetail,
                    'product_code'   => $productCode,
                    'jumlah'         => $jumlah,
                    'harga'          => $harga,
                    'total_harga'    => $subtotal,
                ]);

                // Simpan ke tabel transaksi_all
                TransaksiAll::create([
                    'id_trxall'      => $transaksi_idall,
                    'toko_id'        => $tokoId,
                    'user_id'        => $user->id,
                    'kode_transaksi' => $kodeTrxDetail,
                    'product_code'   => $productCode,
                    'jumlah'         => $jumlah,
                    'type_pembayaran'=> $request->type_pembayaran ?? 'cash_Gudang',
                    'total_harga'    => $subtotal,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                // Kurangi stok gudang
                $gudang = Gudang_stok::where('product_code', $productCode)
                                // ->where('nama_gudang', $tokoId)
                                ->first();
                if ($gudang) {
                    if ($gudang->jumlah_g < $jumlah) {
                        throw new \Exception("Stok produk {$productCode} tidak mencukupi!");
                    }
                    $gudang->decrement('jumlah_g', $jumlah);
                }
            }

            DB::commit();

            // Kirim perintah cetak struk
            // Anda bisa redirect ke route cetak struk atau kirim event ke printer
            // return redirect()->back()->with('success', 'Data berhasil disimpan & struk dicetak!');
           return redirect()->back()->with([
                    'print_id' => $transaksi_idall,
                    'reseler_code' => $Reseler_code,
                    'success' => 'Data berhasil disimpan & struk dicetak!'
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal simpan data: ' . $e->getMessage());
        }
    }

    public function show(string $Reseler_code)
    {
        // ambil semua transaksi reseller tsb
        $data_ctrl = Reseler::where('Reseler_code', $Reseler_code)
                    ->with('produk')
                    ->get();
        $total_harga = number_format($data_ctrl->sum('harga_jual'), 2, "," , ".");

        // ambil 1 baris pertama (atau terakhir) untuk header
        $dtctrl = $data_ctrl->first();
        // dd($dtctrl);
        return view('reseler.show_detail_reseler', compact('dtctrl', 'total_harga','data_ctrl'));
    }

    Public function Cetak_Struk($transaksi_idall, $Reseler_code)
    {
        $dtctrl_transaksi = TransaksiAll::where('id_trxall', $transaksi_idall)->firstOrFail(); // di karekan kode String
        $dtctrl_resler= Reseler::where('Reseler_code',$Reseler_code)
                        ->with('produk')
                        ->get();
        // Hitung total harga langsung dari collection
        $total_harga = $dtctrl_resler->sum('harga_jual');

        return view('reseler.cetak_struk', compact('dtctrl_transaksi', 'dtctrl_resler', 'total_harga'));
    }

}
