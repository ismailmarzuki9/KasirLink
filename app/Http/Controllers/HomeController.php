<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Transaksi;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function index()
    // {
    //     return view('home');
    // }
    public function index()
    {

        $user = Auth::user();

        // Ambil transaksi dengan pagination
        if ($user->role_user === 'admin') {
            // $data = Transaksi::latest()->paginate(20);
            $data = Transaksi::whereDate('tanggal', today())
                    ->latest()
                    ->paginate(20);

            // Total transaksi bulan ini
            $total_bulanan = Transaksi::whereMonth('tanggal', Carbon::now()->month)
                                ->whereYear('tanggal', Carbon::now()->year)
                                ->sum('total_harga');

            // Data untuk grafik per bulan per toko -> GROUP BY toko_id, EXTRACT(YEAR FROM tanggal), EXTRACT(MONTH FROM tanggal)
            // $chartData = Transaksi::selectRaw("toko_id, EXTRACT(MONTH FROM tanggal) AS bulan, SUM(total_harga) AS total")
            //                 ->groupBy('toko_id', 'bulan')
            //                 ->orderBy('bulan')
            //                 ->get();
            $chartData = Transaksi::selectRaw("
                                    toko_id,
                                    EXTRACT(YEAR FROM tanggal) AS tahun,
                                    EXTRACT(MONTH FROM tanggal) AS bulan,
                                    SUM(total_harga) AS total
                                ")
                                ->groupByRaw("toko_id, EXTRACT(YEAR FROM tanggal), EXTRACT(MONTH FROM tanggal)")
                                ->orderByRaw("EXTRACT(YEAR FROM tanggal), EXTRACT(MONTH FROM tanggal)")
                                ->get();

        } elseif ($user->role_user === 'kasir') {
            // $data = Transaksi::where('toko_id', $user->kode_toko)->latest()->paginate(20);
             $data = Transaksi::where('toko_id', $user->kode_toko)
            ->whereDate('tanggal', today())
            ->latest()
            ->paginate(20);

            $total_bulanan = Transaksi::where('toko_id', $user->kode_toko)
                                ->whereMonth('tanggal', Carbon::now()->month)
                                ->whereYear('tanggal', Carbon::now()->year)
                                ->sum('total_harga');

            $chartData = Transaksi::selectRaw("toko_id, DATE_PART('month', tanggal) AS bulan, SUM(total_harga) AS total")
                            ->where('toko_id', $user->kode_toko)
                            ->groupBy('toko_id', 'bulan')
                            ->orderBy('bulan')
                            ->get();
        } elseif ($user->role_user === 'gudang') {
            return redirect()->route('gudang.index');
        }else {
            return redirect()->route('toko.stok_opname');
        }

        return view('home', compact('data', 'total_bulanan', 'chartData'));
    }


}
