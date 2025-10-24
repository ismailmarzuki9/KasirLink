<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Toko_stok;
use Carbon\Carbon;
use DB;

class Asset_ctrl extends Controller
{
   public function index()
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate   = Carbon::now()->endOfMonth();

        // Omset per toko (transaksi bulan ini)
        $omset = Transaksi::select('toko_id', DB::raw('SUM(total_harga) as total_omset'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('toko_id')
            ->get();

        // Valuasi per toko (stok * selling_price)
        $valuasi = Toko_stok::select('kode_toko', DB::raw('SUM(jumlah * selling_price) as total_valuasi'))
            ->groupBy('kode_toko')
            ->get();

        // Gabungkan
        $data = $omset->map(function ($item) use ($valuasi) {
            $val = $valuasi->firstWhere('kode_toko', $item->toko_id);
            return [
                'toko_id' => $item->toko_id,
                'omset'   => $item->total_omset,
                'valuasi' => $val ? $val->total_valuasi : 0,
            ];
        });

        return view('asset.assetview', compact('data'));
    }
}
