<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi_stok;
use App\Models\Produk;
use App\Models\Toko;
use App\Models\Toko_stok;
use App\Models\Gudang_stok;
use App\Models\Surat_jalan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class Cek_StatusPengirinController extends Controller
{

    public function index()
    {
        // $raw_data = Distribusi_stok::all();
        $raw_data = Distribusi_stok::whereIn('status', ['pending', ''])->get();

        // Group by distribusi_code
        $grouped = $raw_data->groupBy('distribusi_code')->map(function ($items) {
            return [
                'product_ids' => $items->pluck('product_code')->unique()->values()->all(),
                'asal' => $items->first()->asal_tipe === 'gudang'
                    ? 'Gudang ' . $items->first()->asal_distribusi
                    : 'Toko ' . $items->first()->asal_distribusi,
                'ke' => $items->first()->nama_toko ?? '-',
                'jumlah_produk' => $items->sum('jumlah_produk'),
                'status' => $items->first()->status,
                'tggl_distribusi' => $items->first()->tggl_distribusi,
                'deskripsi' => $items->first()->deskripsi,
                'created_at' => $items->first()->created_at,
                'updated_at' => $items->first()->updated_at,
                'ids' => $items->pluck('id')->toArray()
            ];
        });

        return view('pengiriman.indexpengiriman', ['data_dari_ctrl' => $grouped]);
    }

    public function store(Request $request)
    {

        $codes = $request->input('distribusi_codes', []);

        if (empty($codes)) {
            return redirect()->route('status_pengiriman_add.index')->with('error', 'Tidak ada data distribusi yang dipilih.');
        }

        // Ambil semua data distribusi stok dengan kode yang dipilih
        $records = Distribusi_stok::whereIn('distribusi_code', $codes)->get();

        if ($records->isEmpty()) {
            return redirect()->route('status_pengiriman_add.index')->with('error', 'Data distribusi tidak ditemukan.');
        }

        // Update status pada setiap distribusi
        foreach ($records as $record)
        {
            if ($record->status === 'dikirim') {
                return redirect()->route('status_pengiriman_add.index')
                    ->with('error', 'Terdapat data yang sudah dikirim, proses dibatalkan.');
            }
        }

        // Kalau semua aman, update status
        foreach ($records as $record)
        {
            $record->status = 'dikirim';
            $record->save();
        }

        // Validasi input tambahan dari request (jika ada)
        // $request->validate([
        //     'pengirim' => 'required|string',
        //     'penerima' => 'required|string',
        //     'status' => 'required'
        // ]);

        // Buat kode surat jalan
        $kode_surat = 'SRJ' . now()->format('YmdHis') . Str::random(5);
        Log::debug('Kode surat jalan: ' . $kode_surat);

        // Simpan ke tabel Surat_jalan
        // foreach ($records as $record) {
            Surat_jalan::create([
                'kode_surat' => $kode_surat,
                'distribusi_code' => $record->distribusi_code,
                'pengirim' => $record->asal_distribusi,
                'penerima' => $record->kode_toko,
                'tanggal_pengiriman' => $record->tggl_distribusi,
                'status' => 'dikirim',
                'last_update' => now(),
            ]);
        // }

        return redirect()->route('status_pengiriman_add.index')->with('success', 'Pengiriman berhasil dibuat.');
    }

    public function show()
    {

    }
}
